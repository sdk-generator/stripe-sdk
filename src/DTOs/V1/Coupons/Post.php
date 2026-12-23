<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Coupons;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCouponsBodyCurrencyOptions, StringMap};
use \StripeSDK\DTOs\V1\Coupons\Post\AppliesTo;
use \StripeSDK\Enums\V1\Coupons\PostDuration;

final class Post extends DTO
{
    public int $amount_off;

    public AppliesTo $applies_to;

    public string $currency;

    public PostCouponsBodyCurrencyOptions $currency_options;

    public PostDuration $duration;

    public int $duration_in_months;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $id;

    public int $max_redemptions;

    public string|stdClass $metadata;

    #[Length(max: 40)]
    public string $name;

    public float $percent_off;

    public int $redeem_by;
}
