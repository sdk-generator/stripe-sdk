<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Quotes\Post\LineItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostQuotesBodyLineItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
