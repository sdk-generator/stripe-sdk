<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ProductMarketingFeature;
use \TypedArray\TypedCollection;

final class ProductMarketingFeatures extends TypedCollection
{
    protected ProductMarketingFeature $type;
}
