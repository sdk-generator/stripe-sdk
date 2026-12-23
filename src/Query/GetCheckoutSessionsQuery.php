<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{GetCheckoutSessionsQueryCreatedOption1, GetCheckoutSessionsQueryCustomerDetails};
use \StripeSDK\Enums\Status10;

final class GetCheckoutSessionsQuery extends QueryParams
{
    public int|GetCheckoutSessionsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public GetCheckoutSessionsQueryCustomerDetails $customer_details;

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

    public Status10 $status;

    #[Length(max: 5000)]
    public string $subscription;
}
