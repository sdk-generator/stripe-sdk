<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{
    GetSubscriptionsQueryAutomaticTax, GetSubscriptionsQueryCreatedOption1,
    GetSubscriptionsQueryCurrentPeriodEndOption1, GetSubscriptionsQueryCurrentPeriodStartOption1
};
use \StripeSDK\Enums\{CollectionMethod, Status58};

final class GetSubscriptionsQuery extends QueryParams
{
    public GetSubscriptionsQueryAutomaticTax $automatic_tax;

    public CollectionMethod $collection_method;

    public int|GetSubscriptionsQueryCreatedOption1 $created;

    public int|GetSubscriptionsQueryCurrentPeriodEndOption1 $current_period_end;

    public int|GetSubscriptionsQueryCurrentPeriodStartOption1 $current_period_start;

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

    public Status58 $status;

    #[Length(max: 5000)]
    public string $test_clock;
}
