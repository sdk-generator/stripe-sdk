<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Quotes\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostQuotesBodyLineItems extends TypedCollection
{
    protected Item $type;
}
