<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The blockchain network that the transaction was sent on.
 *
 * Used by:
 * - payment_method_details_crypto.Network
 */
enum DetailsCryptoEnum: string
{
    case Base = 'base';
    case Ethereum = 'ethereum';
    case Polygon = 'polygon';
    case Solana = 'solana';
    case Sui = 'sui';
    case Tempo = 'tempo';
}
