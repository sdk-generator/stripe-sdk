<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\SubscriptionItems;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public string $starting_after;

    #[Required, Length(max: 5000)]
    public string $subscription;
}
