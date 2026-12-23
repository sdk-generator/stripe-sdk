<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\{GetCreditNotesPreviewLinesQueryLines, GetCreditNotesPreviewLinesQueryRefunds, StringMap};
use \StripeSDK\DTO\GetCreditNotesPreviewLinesQueryShippingCost;
use \StripeSDK\Enums\{EmailType, Reason2};

final class GetCreditNotesPreviewLinesQuery extends QueryParams
{
    public int $amount;

    public int $credit_amount;

    public int $effective_at;

    public EmailType $email_type;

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

    public Reason2 $reason;

    public int $refund_amount;

    public GetCreditNotesPreviewLinesQueryRefunds $refunds;

    public GetCreditNotesPreviewLinesQueryShippingCost $shipping_cost;

    #[Length(max: 5000)]
    public string $starting_after;
}
