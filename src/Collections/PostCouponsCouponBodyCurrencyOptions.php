<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Coupons\ByCoupon\Post\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostCouponsCouponBodyCurrencyOptions extends TypedMap
{
    protected Item $type;
}
