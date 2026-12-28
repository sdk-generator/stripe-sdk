<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Quotes\Post;

use \StripeSDK\DTOs\V1\Quotes\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class LineItems extends TypedCollection
{
    protected Item $type;
}
