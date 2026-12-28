<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SubscriptionItems\Post;

use \StripeSDK\DTOs\V1\SubscriptionItems\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class Discounts extends TypedCollection
{
    protected Item $type;
}
