<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions;

enum PixAmountIncludesIof: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
