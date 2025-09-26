<?php

namespace App\Http\Controllers;

use App\Models\{Transaction, Wallet, User};
use App\Services\WalletService;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WalletController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('auth')];
    }

    public function __construct(private WalletService $service)
    {
    }

    public function index(Request $request)
    {
        $wallet = $request->user()->wallet()->firstOrCreate();
        $tx = Transaction::query()
            ->where(function ($q) use ($wallet) {
                $q->where('from_wallet_id', $wallet->id)
                    ->orWhere('to_wallet_id', $wallet->id);
            })
            ->latest()->limit(20)->get();

        return Inertia::render('Wallet/Index', [
            'balance_cents' => $wallet->balance_cents,
            'transactions' => $tx->map(function ($t) use ($wallet) {
                return [
                    'id' => $t->id,
                    'type' => $t->type,
                    'amount_cents' => $t->amount_cents,
                    'direction' => $t->to_wallet_id === $wallet->id ? 'IN' : 'OUT',
                    'status' => $t->status,
                    'created_at' => $t->created_at->toDateTimeString(),
                    'can_reverse' => $t->status !== 'REVERSED' && in_array($t->type, ['DEPOSIT', 'TRANSFER']),
                ];
            }),
        ]);
    }

    public function deposit(Request $r)
    {
        $r->validate(['amount' => ['required', 'string']]);

        $cents = WalletService::toCents($r->string('amount'));
        $idempotency =
            $r->header('Idempotency-Key')
            ?? $r->string('idempotency')
            ?: (string) Str::uuid();

        $tx = $this->service->deposit($r->user()->id, $cents, $idempotency);

        return back()->with('success', "Depósito realizado. ID #{$tx->id}");
    }

    public function transfer(Request $r)
    {
        $data = $r->validate([
            'to_email' => ['required', 'email', Rule::exists('users', 'email')],
            'amount' => ['required', 'string'],
        ], [
            'to_email.exists' => 'Usuário destinatário não encontrado.',
            'to_email.email' => 'Informe um e-mail válido para o destinatário.',
        ]);

        $toUser = User::whereEmail($data['to_email'])->first();
        $cents = WalletService::toCents($data['amount']);

        $idempotency = $r->header('Idempotency-Key') ?? $r->string('idempotency') ?: (string) Str::uuid();

        $tx = $this->service->transfer($r->user()->id, $toUser->id, $cents, $idempotency);

        return back()->with('success', "Transferência realizada.");
    }

    public function reverse(Request $r, int $id)
    {
        $tx = $this->service->reverse($id, $r->user()->id);
        return back()->with('success', "Reversão criada.");
    }
}

