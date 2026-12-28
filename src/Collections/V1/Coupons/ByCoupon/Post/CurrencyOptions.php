<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Coupons\ByCoupon\Post;

use \StripeSDK\DTOs\V1\Coupons\ByCoupon\Post\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected Item $type;
}
