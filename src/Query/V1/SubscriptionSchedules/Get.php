<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\SubscriptionSchedules;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\CanceledAt\Option1;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\CompletedAt\Option1 as CompletedAtOption1;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\Created\Option1 as CreatedOption1;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\ReleasedAt\Option1 as ReleasedAtOption1;

final class Get extends QueryParams
{
    public int|Option1 $canceled_at;

    public int|CompletedAtOption1 $completed_at;

    public int|CreatedOption1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public int|ReleasedAtOption1 $released_at;

    public bool $scheduled;

    #[Length(max: 5000)]
    public string $starting_after;
}
