<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Product;
use \TypedArray\TypedCollection;

final class GetProductsSearchResponse200Data extends TypedCollection
{
    protected Product $type;
}
