<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Coupon;

use \StripeSDK\DTOs\CouponCurrencyOption;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected CouponCurrencyOption $type;
}
