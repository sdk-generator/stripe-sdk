<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - OffSessionDTOVariant2
 * - OffSessionDTO2Variant2
 */
enum OffSessionDTOVariant2Enum: string
{
    case OneOff = 'one_off';
    case Recurring = 'recurring';
}
