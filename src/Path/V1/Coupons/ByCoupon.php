<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Coupons;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByCoupon extends UriParams
{
    #[Length(max: 5000)]
    public string $coupon;
}
