<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CancelAtDTOVariant2;

enum AtDTOVariant2Enum: string
{
    case MaxBilledUntil = 'max_billed_until';
    case MaxPeriodEnd = 'max_period_end';
    case MinPeriodEnd = 'min_period_end';
}
