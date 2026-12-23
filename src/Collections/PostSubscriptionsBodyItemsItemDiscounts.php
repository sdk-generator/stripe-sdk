<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\Post\Items\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
