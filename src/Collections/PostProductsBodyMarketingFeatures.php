<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostProductsBodyMarketingFeaturesItem;
use \TypedArray\TypedCollection;

final class PostProductsBodyMarketingFeatures extends TypedCollection
{
    protected PostProductsBodyMarketingFeaturesItem $type;
}
