<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostQuotesQuoteBodySubscriptionData extends DTO
{
    public string $description;

    public string|int $effective_date;

    public StringMap $metadata;

    public int|string $trial_period_days;
}
