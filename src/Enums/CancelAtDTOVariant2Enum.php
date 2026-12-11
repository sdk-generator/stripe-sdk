<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - CancelAtDTOVariant2
 * - CancelAtDTO2Variant2
 * - CancelAtDTO3Variant2
 * - CancelAtDTO4Variant2
 * - CancelAtDTO5Variant2
 */
enum CancelAtDTOVariant2Enum: string
{
    case MaxBilledUntil = 'max_billed_until';
    case MaxPeriodEnd = 'max_period_end';
    case MinPeriodEnd = 'min_period_end';
}
