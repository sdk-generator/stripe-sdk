<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * Used by:
 * - treasury_financial_accounts_resource_financial_address.Supported_networksItem
 * - V1.TestHelpers.Treasury.ReceivedCredits.Post.Network
 */
enum ReceivedCreditsEnum: string
{
    case Ach = 'ach';
    case Rtp = 'rtp';
    case UsDomesticWire = 'us_domestic_wire';
}
