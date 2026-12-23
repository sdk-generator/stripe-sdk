<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCouponsCouponBodyCurrencyOptions, StringMap};

final class PostCouponsCouponBody extends DTO
{
    public PostCouponsCouponBodyCurrencyOptions $currency_options;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 40)]
    public string $name;
}
