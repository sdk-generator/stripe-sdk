<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Products\Post\MarketingFeatures\Item;
use \TypedArray\TypedCollection;

final class PostProductsBodyMarketingFeatures extends TypedCollection
{
    protected Item $type;
}
