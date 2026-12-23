<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\BalanceSettings\Post\Payments\Payouts;

enum ScheduleInterval: string
{
    case Daily = 'daily';
    case Manual = 'manual';
    case Monthly = 'monthly';
    case Weekly = 'weekly';
}
