<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }

    public function totalBalance()
    {
        return $this->wallets->sum(function ($wallet) {
            return $wallet->balance();
        });
    }
}
