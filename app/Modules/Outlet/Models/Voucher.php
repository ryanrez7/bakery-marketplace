<?php

namespace App\Modules\Outlet\Models;

use App\Modules\Outlet\Enums\VoucherStatus;
use App\Modules\Outlet\Models\Concerns\BelongsToBakery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Voucher extends Model
{
    use BelongsToBakery;

    protected $fillable = [
        'bakery_id', 'order_id', 'product_id', 'token', 'quantity', 'amount',
        'status', 'expires_at', 'redeemed_at', 'redeemed_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => VoucherStatus::class,
            'quantity' => 'integer',
            'amount' => 'integer',
            'expires_at' => 'datetime',
            'redeemed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}