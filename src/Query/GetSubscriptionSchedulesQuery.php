<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\CanceledAt\Option1;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\CompletedAt\Option1 as Option12;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\Created\Option1 as Option13;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\ReleasedAt\Option1 as Option14;

final class GetSubscriptionSchedulesQuery extends QueryParams
{
    public int|Option1 $canceled_at;

    public int|Option12 $completed_at;

    public int|Option13 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public int|Option14 $released_at;

    public bool $scheduled;

    #[Length(max: 5000)]
    public string $starting_after;
}
