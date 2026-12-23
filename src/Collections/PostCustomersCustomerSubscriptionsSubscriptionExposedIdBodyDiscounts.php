<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
