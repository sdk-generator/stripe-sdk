<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ProductFeature;
use \TypedArray\TypedCollection;

final class ProductFeatureArray extends TypedCollection
{
    protected ProductFeature $type;
}
