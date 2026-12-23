<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostQuotesQuoteBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
