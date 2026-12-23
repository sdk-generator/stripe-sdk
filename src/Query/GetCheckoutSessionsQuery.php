<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Get\Query\CustomerDetails;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Get\Query\Created\Option1;
use \StripeSDK\Enums\V1\Checkout\Sessions\Get\QueryStatus;

final class GetCheckoutSessionsQuery extends QueryParams
{
    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public CustomerDetails $customer_details;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $payment_intent;

    #[Length(max: 5000)]
    public string $payment_link;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;

    #[Length(max: 5000)]
    public string $subscription;
}
