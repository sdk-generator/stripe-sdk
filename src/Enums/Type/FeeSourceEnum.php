<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of object that created the application fee.
 *
 * Used by:
 * - platform_earning_fee_source.Type
 */
enum FeeSourceEnum: string
{
    case Charge = 'charge';
    case Payout = 'payout';
}
