<?php

namespace App\Modules\Outlet\Models;

use App\Modules\Outlet\Models\Concerns\BelongsToBakery;
use Illuminate\Database\Eloquent\Model;

class RedemptionLog extends Model
{
    use BelongsToBakery;

    protected $fillable = [
        'bakery_id', 'voucher_id', 'scanned_by', 'token_input',
        'result', 'reason_code', 'message', 'ip_address',
    ];
}