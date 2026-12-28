<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\OptionalItems\Item;
use \TypedArray\TypedCollection;

final class OptionalItems extends TypedCollection
{
    protected Item $type;
}
