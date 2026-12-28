<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\WalletOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutLinkWalletOptionsDisplay;

final class Link extends DTO
{
    public CheckoutLinkWalletOptionsDisplay $display;
}
