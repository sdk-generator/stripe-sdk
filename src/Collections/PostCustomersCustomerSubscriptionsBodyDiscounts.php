<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostCustomersCustomerSubscriptionsBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
