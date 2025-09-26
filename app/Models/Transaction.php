<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'type',
        'from_wallet_id',
        'to_wallet_id',
        'amount_cents',
        'status',
        'related_id',
        'idempotency_key',
        'meta'
    ];
    protected $casts = ['meta' => 'array'];
    public function fromWallet()
    {
        return $this->belongsTo(Wallet::class, 'from_wallet_id');
    }
    public function toWallet()
    {
        return $this->belongsTo(Wallet::class, 'to_wallet_id');
    }
    public function related()
    {
        return $this->belongsTo(Transaction::class, 'related_id');
    }
}
