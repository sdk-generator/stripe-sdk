<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Prices\Post\Tiers\Item;
use \TypedArray\TypedCollection;

final class PostPricesBodyTiers extends TypedCollection
{
    protected Item $type;
}
