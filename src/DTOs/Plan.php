<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PlanTiers, StringMap};
use \StripeSDK\Enums\{BillingScheme, Interval5, TiersMode, UsageType};

final class Plan extends DTO
{
    #[Required]
    public bool $active;

    public ?int $amount;

    public ?string $amount_decimal;

    #[Required]
    public BillingScheme $billing_scheme;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public Interval5 $interval;

    #[Required]
    public int $interval_count;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $meter;

    #[Length(max: 5000), NullableField]
    public ?string $nickname;

    #[Wire('object')]
    public const string OBJECT = 'plan';

    #[Discriminator('deleted', ['true' => DeletedProduct::class], whenMissing: Product::class)]
    public string|Product|DeletedProduct|null $product;

    public PlanTiers $tiers;

    public ?TiersMode $tiers_mode;

    public ?TransformUsage $transform_usage;

    public ?int $trial_period_days;

    #[Required]
    public UsageType $usage_type;
}
