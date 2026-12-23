<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Product;
use \TypedArray\TypedCollection;

final class GetProductsSearchResponse200Data extends TypedCollection
{
    protected Product $type;
}
