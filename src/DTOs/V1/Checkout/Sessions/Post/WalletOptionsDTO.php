<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

/**
 * wallet_options_param
 *
 * Wallet-specific configuration.
 */
final class WalletOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\WalletOptions\OptionsLinkDTO $link;
}
