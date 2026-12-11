<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The token service provider / card network associated with the token.
 *
 * Used by:
 * - issuing.token.Network
 * - issuing_network_token_network_data.Type
 */
enum IssuingTokenEnum: string
{
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
