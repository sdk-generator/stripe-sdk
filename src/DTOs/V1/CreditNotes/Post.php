<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CreditNotes;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCreditNotesBodyLines, PostCreditNotesBodyRefunds, StringMap};
use \StripeSDK\DTOs\V1\CreditNotes\Post\ShippingCost;
use \StripeSDK\Enums\V1\CreditNotes\{PostEmailType, PostReason};

final class Post extends DTO
{
    public int $amount;

    public int $credit_amount;

    public int $effective_at;

    public PostEmailType $email_type;

    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $invoice;

    public PostCreditNotesBodyLines $lines;

    #[Length(max: 5000)]
    public string $memo;

    public StringMap $metadata;

    public int $out_of_band_amount;

    public PostReason $reason;

    public int $refund_amount;

    public PostCreditNotesBodyRefunds $refunds;

    public ShippingCost $shipping_cost;
}
