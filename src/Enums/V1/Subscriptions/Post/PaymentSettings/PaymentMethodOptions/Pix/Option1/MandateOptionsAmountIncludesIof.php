<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions\Pix\Option1;

enum MandateOptionsAmountIncludesIof: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
