<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Quotes\Post\SubscriptionData\BillingMode;

final class SubscriptionData extends DTO
{
    public BillingMode $billing_mode;

    #[Length(max: 500)]
    public string $description;

    public string|int $effective_date;

    public StringMap $metadata;

    public int|string $trial_period_days;
}
