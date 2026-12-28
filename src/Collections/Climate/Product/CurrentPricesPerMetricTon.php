<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Climate\Product;

use \StripeSDK\DTOs\ClimateRemovalsProductsPrice;
use \TypedArray\TypedMap;

final class CurrentPricesPerMetricTon extends TypedMap
{
    protected ClimateRemovalsProductsPrice $type;
}
