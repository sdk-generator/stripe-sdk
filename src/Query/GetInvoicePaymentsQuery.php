<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\InvoicePayments\Get\Query\Payment;
use \StripeSDK\DTOs\V1\InvoicePayments\Get\Query\Created\Option1;
use \StripeSDK\Enums\V1\InvoicePayments\Get\QueryStatus;

final class GetInvoicePaymentsQuery extends QueryParams
{
    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $invoice;

    public int $limit;

    public Payment $payment;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;
}
