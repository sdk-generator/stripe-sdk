<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Plans;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Plans\Post\Tiers;
use \StripeSDK\DTOs\V1\Plans\Post\TransformUsage;
use \StripeSDK\DTOs\V1\Plans\Post\Product\Option1;
use \StripeSDK\Enums\{PlanBillingScheme, PlanInterval, PlanTiersMode, PlanUsageType};

final class Post extends DTO
{
    public bool $active;

    public int $amount;

    public string $amount_decimal;

    public PlanBillingScheme $billing_scheme;

    #[Required]
    public string $currency;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $id;

    #[Required]
    public PlanInterval $interval;

    public int $interval_count;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $meter;

    #[Length(max: 5000)]
    public string $nickname;

    public string|Option1 $product;

    public Tiers $tiers;

    public PlanTiersMode $tiers_mode;

    public TransformUsage $transform_usage;

    public int $trial_period_days;

    public PlanUsageType $usage_type;
}
