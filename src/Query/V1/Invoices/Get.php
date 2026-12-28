<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Invoices;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Invoices\Get\Query\Created\Option1;
use \StripeSDK\DTOs\V1\Invoices\Get\Query\DueDate\Option1 as DueDateOption1;
use \StripeSDK\Enums\{InvoiceCollectionMethod, InvoiceStatus};

final class Get extends QueryParams
{
    public InvoiceCollectionMethod $collection_method;

    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public int|DueDateOption1 $due_date;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public InvoiceStatus $status;

    #[Length(max: 5000)]
    public string $subscription;
}
