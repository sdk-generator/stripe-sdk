<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CouponCurrencyOption;
use \TypedArray\TypedMap;

final class CouponCurrencyOptions extends TypedMap
{
    protected CouponCurrencyOption $type;
}
