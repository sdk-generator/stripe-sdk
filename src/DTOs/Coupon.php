<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\Coupon\CurrencyOptions;
use \StripeSDK\Enums\CouponDuration;

final class Coupon extends DTO
{
    public ?int $amount_off;

    public CouponAppliesTo $applies_to;

    #[Required]
    public int $created;

    public ?string $currency;

    public CurrencyOptions $currency_options;

    #[Required]
    public CouponDuration $duration;

    public ?int $duration_in_months;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?int $max_redemptions;

    public ?StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Wire('object')]
    public const string OBJECT = 'coupon';

    public ?float $percent_off;

    public ?int $redeem_by;

    #[Required]
    public int $times_redeemed;

    #[Required]
    public bool $valid;
}
