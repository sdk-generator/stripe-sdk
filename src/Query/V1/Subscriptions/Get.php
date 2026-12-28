<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Subscriptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Subscriptions\Get\Query\AutomaticTax;
use \StripeSDK\DTOs\V1\Subscriptions\Get\Query\Created\Option1;
use \StripeSDK\DTOs\V1\Subscriptions\Get\Query\CurrentPeriodEnd\Option1 as CurrentPeriodEndOption1;
use \StripeSDK\DTOs\V1\Subscriptions\Get\Query\CurrentPeriodStart\Option1 as CurrentPeriodStartOption1;
use \StripeSDK\Enums\InvoiceCollectionMethod;
use \StripeSDK\Enums\V1\Subscriptions\Get\QueryStatus;

final class Get extends QueryParams
{
    public AutomaticTax $automatic_tax;

    public InvoiceCollectionMethod $collection_method;

    public int|Option1 $created;

    public int|CurrentPeriodEndOption1 $current_period_end;

    public int|CurrentPeriodStartOption1 $current_period_start;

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
