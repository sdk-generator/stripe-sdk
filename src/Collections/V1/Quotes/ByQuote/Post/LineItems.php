<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Quotes\ByQuote\Post;

use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class LineItems extends TypedCollection
{
    protected Item $type;
}
