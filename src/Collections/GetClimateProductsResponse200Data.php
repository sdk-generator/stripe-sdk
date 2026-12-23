<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ClimateProduct;
use \TypedArray\TypedCollection;

final class GetClimateProductsResponse200Data extends TypedCollection
{
    protected ClimateProduct $type;
}
