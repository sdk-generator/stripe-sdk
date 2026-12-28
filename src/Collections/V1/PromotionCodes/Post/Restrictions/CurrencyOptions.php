<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PromotionCodes\Post\Restrictions;

use \StripeSDK\DTOs\V1\PromotionCodes\Post\Restrictions\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected Item $type;
}
