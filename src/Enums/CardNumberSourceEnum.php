<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The method used for tokenizing a card.
 *
 * Used by:
 * - issuing_network_token_wallet_provider.Card_number_source
 */
enum CardNumberSourceEnum: string
{
    case App = 'app';
    case Manual = 'manual';
    case OnFile = 'on_file';
    case Other = 'other';
}
