<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post\Restrictions\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostPromotionCodesPromotionCodeBodyRestrictionsCurrencyOptions extends TypedMap
{
    protected Item $type;
}
