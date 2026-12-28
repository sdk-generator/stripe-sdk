<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Products\ById\Post;

use \StripeSDK\DTOs\V1\Products\ById\Post\MarketingFeatures\Item;
use \TypedArray\TypedCollection;

final class MarketingFeatures extends TypedCollection
{
    protected Item $type;
}
