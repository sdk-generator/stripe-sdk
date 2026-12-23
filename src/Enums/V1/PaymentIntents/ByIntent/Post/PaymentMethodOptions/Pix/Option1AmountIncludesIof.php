<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\Pix;

enum Option1AmountIncludesIof: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
