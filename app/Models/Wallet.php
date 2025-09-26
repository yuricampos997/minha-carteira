<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = ['user_id', 'balance_cents'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function outgoing()
    {
        return $this->hasMany(Transaction::class, 'from_wallet_id');
    }
    public function incoming()
    {
        return $this->hasMany(Transaction::class, 'to_wallet_id');
    }
}
