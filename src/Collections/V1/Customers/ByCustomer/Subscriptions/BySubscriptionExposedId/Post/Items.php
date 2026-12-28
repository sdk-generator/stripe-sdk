<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\Items\Item;
use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    protected Item $type;
}
