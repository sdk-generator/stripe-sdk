<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CouponCurrencyOption;
use \TypedArray\TypedMap;

final class CouponCurrencyOptions extends TypedMap
{
    protected CouponCurrencyOption $type;
}
