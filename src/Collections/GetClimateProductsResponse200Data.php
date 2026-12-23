<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Climate\Product;
use \TypedArray\TypedCollection;

final class GetClimateProductsResponse200Data extends TypedCollection
{
    protected Product $type;
}
