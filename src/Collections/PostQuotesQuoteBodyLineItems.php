<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostQuotesQuoteBodyLineItems extends TypedCollection
{
    protected Item $type;
}
