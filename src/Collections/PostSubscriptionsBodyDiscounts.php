<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
