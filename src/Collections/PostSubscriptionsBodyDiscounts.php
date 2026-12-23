<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostSubscriptionsBodyDiscountsItem;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyDiscounts extends TypedCollection
{
    protected PostSubscriptionsBodyDiscountsItem $type;
}
