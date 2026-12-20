<?php

namespace App\Modules\Outlet\Models\Concerns;

use App\Modules\Outlet\Models\Bakery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToBakery
{
    protected static function bootBelongsToBakery(): void
    {
        // Fail-closed: staf outlet hanya melihat data dengan bakery_id miliknya.
        // Jika bakery_id kosong, hasilnya 0 (bukan semua data).
        static::addGlobalScope('bakery', function (Builder $builder) {
            $user = auth()->user();

            if ($user && $user->role === 'outlet') {
                $builder->where(
                    $builder->getModel()->getTable().'.bakery_id',
                    (int) ($user->bakery_id ?? 0)
                );
            }
        });

        static::creating(function (Model $model) {
            $user = auth()->user();

            if (empty($model->bakery_id) && $user && $user->role === 'outlet') {
                $model->bakery_id = $user->bakery_id;
            }
        });
    }

    public function bakery(): BelongsTo
    {
        return $this->belongsTo(Bakery::class);
    }
}