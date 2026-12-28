<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Billing;

enum MeterEventAdjustmentStatus: string
{
    case Complete = 'complete';
    case Pending = 'pending';
}
