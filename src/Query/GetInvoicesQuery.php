<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{GetInvoicesQueryCreatedOption1, GetInvoicesQueryDueDateOption1};
use \StripeSDK\Enums\{CollectionMethod, Status20};

final class GetInvoicesQuery extends QueryParams
{
    public CollectionMethod $collection_method;

    public int|GetInvoicesQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public int|GetInvoicesQueryDueDateOption1 $due_date;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status20 $status;

    #[Length(max: 5000)]
    public string $subscription;
}
