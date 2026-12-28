<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Coupons\ByCoupon;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Coupons\ByCoupon\Post\CurrencyOptions;

final class Post extends DTO
{
    public CurrencyOptions $currency_options;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 40)]
    public string $name;
}
