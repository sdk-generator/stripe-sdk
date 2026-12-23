<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type21;

final class CreditNoteRefund extends DTO
{
    #[Required]
    public int $amount_refunded;

    public ?CreditNotesPaymentRecordRefund $payment_record_refund;

    #[Required]
    public string|Refund $refund;

    public ?Type21 $type;
}
