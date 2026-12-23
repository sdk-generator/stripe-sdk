<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Pix\Option1;

enum MandateOptionsAmountIncludesIof: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
