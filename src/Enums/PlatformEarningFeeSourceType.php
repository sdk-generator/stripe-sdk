<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PlatformEarningFeeSourceType: string
{
    case Charge = 'charge';
    case Payout = 'payout';
}
