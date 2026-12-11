<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The card network for this settlement. One of ["visa", "maestro", "mastercard"]
 *
 * Used by:
 * - V1.TestHelpers.Issuing.Settlements.Post.Network
 */
enum IssuingSettlementsEnum: string
{
    case Maestro = 'maestro';
    case Visa = 'visa';
}
