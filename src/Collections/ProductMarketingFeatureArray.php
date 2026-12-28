<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ProductMarketingFeature;
use \TypedArray\TypedCollection;

final class ProductMarketingFeatureArray extends TypedCollection
{
    protected ProductMarketingFeature $type;
}
