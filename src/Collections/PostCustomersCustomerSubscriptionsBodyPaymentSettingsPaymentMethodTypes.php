<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\Post\PaymentSettings\PaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected PaymentMethodTypes $type;
}
