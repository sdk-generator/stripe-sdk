<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostQuotesBodySubscriptionData extends DTO
{
    public PostQuotesBodySubscriptionDataBillingMode $billing_mode;

    #[Length(max: 500)]
    public string $description;

    public string|int $effective_date;

    public StringMap $metadata;

    public int|string $trial_period_days;
}
