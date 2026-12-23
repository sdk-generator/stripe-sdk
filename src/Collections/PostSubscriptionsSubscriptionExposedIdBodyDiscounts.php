<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsSubscriptionExposedIdBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
