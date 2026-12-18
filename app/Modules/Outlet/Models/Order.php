<?php

namespace App\Modules\Outlet\Models;

use App\Models\User;
use App\Modules\Outlet\Models\Concerns\BelongsToBakery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use BelongsToBakery;

    protected $fillable = ['bakery_id', 'user_id', 'code', 'total_amount', 'status'];

    protected function casts(): array
    {
        return ['total_amount' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}