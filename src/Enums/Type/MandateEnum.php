<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the mandate.
 *
 * Used by:
 * - mandate.Type
 */
enum MandateEnum: string
{
    case MultiUse = 'multi_use';
    case SingleUse = 'single_use';
}
