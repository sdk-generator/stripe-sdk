<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Coupons\Post\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostCouponsBodyCurrencyOptions extends TypedMap
{
    protected Item $type;
}
