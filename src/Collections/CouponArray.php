<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Coupon;
use \TypedArray\TypedCollection;

final class CouponArray extends TypedCollection
{
    protected Coupon $type;
}
