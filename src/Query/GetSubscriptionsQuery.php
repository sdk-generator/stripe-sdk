<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Subscriptions\Get\Query\AutomaticTax;
use \StripeSDK\DTOs\V1\Subscriptions\Get\Query\Created\Option1;
use \StripeSDK\DTOs\V1\Subscriptions\Get\Query\CurrentPeriodEnd\Option1 as Option12;
use \StripeSDK\DTOs\V1\Subscriptions\Get\Query\CurrentPeriodStart\Option1 as Option13;
use \StripeSDK\Enums\V1\Subscriptions\Get\{QueryCollectionMethod, QueryStatus};

final class GetSubscriptionsQuery extends QueryParams
{
    public AutomaticTax $automatic_tax;

    public QueryCollectionMethod $collection_method;

    public int|Option1 $created;

    public int|Option12 $current_period_end;

    public int|Option13 $current_period_start;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $price;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;

    #[Length(max: 5000)]
    public string $test_clock;
}
