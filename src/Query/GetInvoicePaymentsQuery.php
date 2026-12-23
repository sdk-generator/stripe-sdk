<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{GetInvoicePaymentsQueryCreatedOption1, GetInvoicePaymentsQueryPayment};
use \StripeSDK\Enums\Status56;

final class GetInvoicePaymentsQuery extends QueryParams
{
    public int|GetInvoicePaymentsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $invoice;

    public int $limit;

    public GetInvoicePaymentsQueryPayment $payment;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status56 $status;
}
