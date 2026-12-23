<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\{GetCreditNotesPreviewLinesQueryLines, GetCreditNotesPreviewLinesQueryRefunds, StringMap};
use \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\ShippingCost;
use \StripeSDK\Enums\V1\CreditNotes\Preview\Lines\Get\{QueryEmailType, QueryReason};

final class GetCreditNotesPreviewLinesQuery extends QueryParams
{
    public int $amount;

    public int $credit_amount;

    public int $effective_at;

    public QueryEmailType $email_type;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $invoice;

    public int $limit;

    public GetCreditNotesPreviewLinesQueryLines $lines;

    #[Length(max: 5000)]
    public string $memo;

    public StringMap $metadata;

    public int $out_of_band_amount;

    public QueryReason $reason;

    public int $refund_amount;

    public GetCreditNotesPreviewLinesQueryRefunds $refunds;

    public ShippingCost $shipping_cost;

    #[Length(max: 5000)]
    public string $starting_after;
}
