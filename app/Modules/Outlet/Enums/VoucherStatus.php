<?php

namespace App\Modules\Outlet\Enums;

enum VoucherStatus: string
{
    case Active = 'ACTIVE';
    case Redeemed = 'REDEEMED';
    case Expired = 'EXPIRED';
}