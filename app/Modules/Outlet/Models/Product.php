<?php

namespace App\Modules\Outlet\Models;

use App\Modules\Outlet\Models\Concerns\BelongsToBakery;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use BelongsToBakery;

    protected $fillable = ['bakery_id', 'name', 'description', 'price', 'image_path', 'is_available'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_available' => 'boolean',
        ];
    }
}