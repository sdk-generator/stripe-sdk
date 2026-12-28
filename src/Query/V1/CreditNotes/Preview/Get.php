<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\CreditNotes\Preview;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\CreditNotes\Preview\Get\Query\{Lines, Refunds};
use \StripeSDK\DTOs\V1\CreditNotes\Preview\Get\Query\ShippingCost;
use \StripeSDK\Enums\CreditNoteReason;
use \StripeSDK\Enums\V1\CreditNotes\Preview\Get\QueryEmailType;

final class Get extends QueryParams
{
    public int $amount;

    public int $credit_amount;

    public int $effective_at;

    public QueryEmailType $email_type;

    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $invoice;

    public Lines $lines;

    #[Length(max: 5000)]
    public string $memo;

    public StringMap $metadata;

    public int $out_of_band_amount;

    public CreditNoteReason $reason;

    public int $refund_amount;

    public Refunds $refunds;

    public ShippingCost $shipping_cost;
}
