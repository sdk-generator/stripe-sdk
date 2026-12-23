<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostSubscriptionsBodyItemsItem;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyItems extends TypedCollection
{
    protected PostSubscriptionsBodyItemsItem $type;
}
