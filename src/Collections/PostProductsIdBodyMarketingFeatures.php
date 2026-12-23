<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Products\ById\Post\MarketingFeatures\Item;
use \TypedArray\TypedCollection;

final class PostProductsIdBodyMarketingFeatures extends TypedCollection
{
    protected Item $type;
}
