<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Quotes\Post\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostQuotesBodyDiscounts extends TypedCollection
{
    protected Item $type;
}
