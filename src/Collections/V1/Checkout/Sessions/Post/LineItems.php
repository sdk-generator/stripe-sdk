<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class LineItems extends TypedCollection
{
    protected Item $type;
}
