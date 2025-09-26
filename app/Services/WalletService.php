<?php

namespace App\Services;

use App\Models\{Wallet, Transaction, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class WalletService
{
    public static function toCents(string|int $amount): int
    {
        if (is_int($amount)) {
            return $amount;
        }

        $s = trim((string) $amount);
        if ($s === '') {
            return 0;
        }

        if (preg_match('/^\d+$/', $s)) {
            return (int) $s;
        }

        $s = preg_replace('/[^\d,.\-]/', '', $s) ?? '0';

        if (str_contains($s, ',')) {
            $s = str_replace('.', '', $s);
            $s = str_replace(',', '.', $s);
        }

        $float = (float) $s;
        return (int) round($float * 100);
    }

    public function deposit(int $userId, int $amountCents, ?string $idempotency = null): Transaction
    {
        if ($amountCents <= 0) {
            throw ValidationException::withMessages(['amount' => 'Valor deve ser positivo.']);
        }

        if ($idempotency) {
            $existing = Transaction::where('idempotency_key', $idempotency)->first();
            if ($existing)
                return $existing;
        }

        return DB::transaction(function () use ($userId, $amountCents, $idempotency) {
            $wallet = Wallet::where('user_id', $userId)->lockForUpdate()->firstOrFail();
            $wallet->balance_cents += $amountCents;
            $wallet->save();

            return Transaction::create([
                'type' => 'DEPOSIT',
                'from_wallet_id' => null,
                'to_wallet_id' => $wallet->id,
                'amount_cents' => $amountCents,
                'status' => 'COMPLETED',
                'idempotency_key' => $idempotency,
                'meta' => null,
            ]);
        });
    }

    public function transfer(int $fromUserId, int $toUserId, int $amountCents, ?string $idempotency = null)
    {
        $from = Wallet::firstOrCreate(['user_id' => $fromUserId]);
        $to = Wallet::firstOrCreate(['user_id' => $toUserId]);

        if ($amountCents <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Informe um valor maior que zero.',
            ]);
        }

        if ($from->balance_cents < $amountCents) {
            throw ValidationException::withMessages([
                'amount' => 'Saldo insuficiente para realizar a transferência.',
            ]);
        }

        if ($idempotency) {
            $existing = Transaction::where('idempotency_key', $idempotency)->first();
            if ($existing)
                return $existing;
        }

        return DB::transaction(function () use ($fromUserId, $toUserId, $amountCents, $idempotency) {
            $from = Wallet::where('user_id', $fromUserId)->firstOrFail();
            $to = Wallet::where('user_id', $toUserId)->firstOrFail();

            $first = $from->id < $to->id ? $from : $to;
            $second = $from->id < $to->id ? $to : $from;

            Wallet::whereKey($first->id)->lockForUpdate()->first();
            Wallet::whereKey($second->id)->lockForUpdate()->first();

            if ($from->balance_cents < $amountCents) {
                throw ValidationException::withMessages([
                    'balance' => 'Saldo
                    insuficiente.'
                ]);
            }

            $from->balance_cents -= $amountCents;
            $to->balance_cents += $amountCents;
            $from->save();
            $to->save();

            return Transaction::create([
                'type' => 'TRANSFER',
                'from_wallet_id' => $from->id,
                'to_wallet_id' => $to->id,
                'amount_cents' => $amountCents,
                'status' => 'COMPLETED',
                'idempotency_key' => $idempotency,
            ]);
        });
    }

    public function reverse(int $transactionId, int $requesterUserId): Transaction
    {
        $original = Transaction::with(['fromWallet', 'toWallet'])->findOrFail($transactionId);

        $walletIds = array_filter([$original->from_wallet_id, $original->to_wallet_id]);
        $isParticipant = Wallet::whereIn('id', $walletIds)
            ->where('user_id', $requesterUserId)->exists();
        if (!$isParticipant) {
            throw ValidationException::withMessages(['auth' => 'Sem permissão para reverter esta operação.']);
        }

        if ($original->status === 'REVERSED' || Transaction::where('related_id', $original->id)->exists()) {
            throw ValidationException::withMessages(['reverse' => 'Transação já foi revertida.']);
        }

        return DB::transaction(function () use ($original) {
            $amount = $original->amount_cents;

            if ($original->type === 'DEPOSIT') {
                $to = Wallet::lockForUpdate()->findOrFail($original->to_wallet_id);
                $to->balance_cents -= $amount;
                $to->save();
            } elseif ($original->type === 'TRANSFER') {
                $from = Wallet::lockForUpdate()->findOrFail($original->from_wallet_id);
                $to = Wallet::lockForUpdate()->findOrFail($original->to_wallet_id);

                $to->balance_cents -= $amount;
                $from->balance_cents += $amount;

                $to->save();
                $from->save();
            } else {
                throw ValidationException::withMessages(['type' => 'Tipo não reversível.']);
            }

            $reversal = Transaction::create([
                'type' => 'REVERSAL',
                'from_wallet_id' => $original->to_wallet_id, // espelha
                'to_wallet_id' => $original->from_wallet_id,
                'amount_cents' => $amount,
                'status' => 'COMPLETED',
                'related_id' => $original->id,
                'meta' => ['reason' => 'User request or inconsistency'],
            ]);

            $original->status = 'REVERSED';
            $original->save();

            return $reversal;
        });
    }

    public function userByEmail(string $email): User
    {
        $user = User::where('email', $email)->first();
        if (!$user)
            throw new ModelNotFoundException('Destinatário não encontrado');
        return $user;
    }
}