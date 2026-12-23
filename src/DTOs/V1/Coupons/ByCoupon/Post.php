<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Coupons\ByCoupon;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCouponsCouponBodyCurrencyOptions, StringMap};

final class Post extends DTO
{
    public PostCouponsCouponBodyCurrencyOptions $currency_options;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 40)]
    public string $name;
}
