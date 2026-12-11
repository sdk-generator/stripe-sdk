<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The card network for this settlement report. One of ["visa", "maestro", "mastercard"]
 *
 * Used by:
 * - issuing.settlement.Network
 */
enum IssuingSettlementEnum: string
{
    case Maestro = 'maestro';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
