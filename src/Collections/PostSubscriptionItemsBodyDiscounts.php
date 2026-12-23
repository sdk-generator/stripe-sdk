<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostSubscriptionItemsBodyDiscountsItem;
use \TypedArray\TypedCollection;

final class PostSubscriptionItemsBodyDiscounts extends TypedCollection
{
    protected PostSubscriptionItemsBodyDiscountsItem $type;
}
