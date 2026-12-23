<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\LineItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostQuotesQuoteBodyLineItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
