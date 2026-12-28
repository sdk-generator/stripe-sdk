<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class QuotesResourceSubscriptionDataSubscriptionData extends DTO
{
    #[Required]
    public QuotesResourceSubscriptionDataBillingMode $billing_mode;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?int $effective_date;

    public ?StringMap $metadata;

    public ?int $trial_period_days;
}
