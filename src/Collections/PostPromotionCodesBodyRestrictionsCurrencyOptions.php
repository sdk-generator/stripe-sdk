<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PromotionCodes\Post\Restrictions\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostPromotionCodesBodyRestrictionsCurrencyOptions extends TypedMap
{
    protected Item $type;
}
