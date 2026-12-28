<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Products\Post\DefaultPriceData\CurrencyOptions\Item;

use \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptions\Item\Tiers\Item;
use \TypedArray\TypedCollection;

final class Tiers extends TypedCollection
{
    protected Item $type;
}
