<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\{GetCreditNotesPreviewQueryLines, GetCreditNotesPreviewQueryRefunds, StringMap};
use \StripeSDK\DTO\GetCreditNotesPreviewQueryShippingCost;
use \StripeSDK\Enums\{EmailType, Reason2};

final class GetCreditNotesPreviewQuery extends QueryParams
{
    public int $amount;

    public int $credit_amount;

    public int $effective_at;

    public EmailType $email_type;

    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $invoice;

    public GetCreditNotesPreviewQueryLines $lines;

    #[Length(max: 5000)]
    public string $memo;

    public StringMap $metadata;

    public int $out_of_band_amount;

    public Reason2 $reason;

    public int $refund_amount;

    public GetCreditNotesPreviewQueryRefunds $refunds;

    public GetCreditNotesPreviewQueryShippingCost $shipping_cost;
}
