<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PromotionCodes\ByPromotionCode\Post\Restrictions;

use \StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post\Restrictions\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected Item $type;
}
