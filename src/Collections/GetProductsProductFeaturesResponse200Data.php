<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ProductFeature;
use \TypedArray\TypedCollection;

final class GetProductsProductFeaturesResponse200Data extends TypedCollection
{
    protected ProductFeature $type;
}
