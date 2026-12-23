<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\Items\Item;
use \TypedArray\TypedCollection;

final class PostCustomersCustomerSubscriptionsBodyItems extends TypedCollection
{
    protected Item $type;
}
