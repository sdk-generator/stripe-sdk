<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\Items\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsSubscriptionExposedIdBodyItems extends TypedCollection
{
    protected Item $type;
}
