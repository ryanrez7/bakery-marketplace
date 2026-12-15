<?php

namespace App\Modules\Outlet\Models;

use App\Modules\Outlet\Models\Concerns\BelongsToBakery;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    use BelongsToBakery;

    protected $fillable = [
        'bakery_id', 'amount', 'status', 'bank_name', 'account_number',
        'account_name', 'notes', 'requested_at', 'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'requested_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }
}