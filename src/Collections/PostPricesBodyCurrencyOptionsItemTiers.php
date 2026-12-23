<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Prices\Post\CurrencyOptions\Item\Tiers\Item;
use \TypedArray\TypedCollection;

final class PostPricesBodyCurrencyOptionsItemTiers extends TypedCollection
{
    protected Item $type;
}
