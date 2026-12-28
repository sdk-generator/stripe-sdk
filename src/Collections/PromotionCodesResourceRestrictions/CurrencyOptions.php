<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PromotionCodesResourceRestrictions;

use \StripeSDK\DTOs\PromotionCodeCurrencyOption;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected PromotionCodeCurrencyOption $type;
}
