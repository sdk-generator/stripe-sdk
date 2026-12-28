<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings;

use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodTypes\Item;
use \TypedArray\TypedMap;

final class PaymentMethodTypes extends TypedMap
{
    protected Item $type;
}
