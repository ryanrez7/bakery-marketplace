<?php

namespace App\Modules\Outlet\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bakery extends Model
{
    protected $fillable = [
        'name', 'slug', 'phone', 'address', 'latitude', 'longitude', 'pickup_notes',
        'bank_name', 'bank_account_number', 'bank_account_name',
        'hold_balance', 'available_balance', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'hold_balance' => 'integer',
            'available_balance' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class);
    }
}