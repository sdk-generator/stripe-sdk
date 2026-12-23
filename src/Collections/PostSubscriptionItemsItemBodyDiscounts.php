<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionItemsItemBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
