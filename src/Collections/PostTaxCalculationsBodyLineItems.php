<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Tax\Calculations\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostTaxCalculationsBodyLineItems extends TypedCollection
{
    protected Item $type;
}
