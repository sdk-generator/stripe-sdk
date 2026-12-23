<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\WalletOptions;

enum LinkDisplay: string
{
    case Auto = 'auto';
    case NeverModel = 'never';
}
