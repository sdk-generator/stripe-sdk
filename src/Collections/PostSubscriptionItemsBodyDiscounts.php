<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionItems\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionItemsBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
