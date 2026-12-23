<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Coupon;
use \TypedArray\TypedCollection;

final class GetCouponsResponse200Data extends TypedCollection
{
    protected Coupon $type;
}
