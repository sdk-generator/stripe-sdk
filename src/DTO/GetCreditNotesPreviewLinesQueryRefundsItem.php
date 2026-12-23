<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type21;

final class GetCreditNotesPreviewLinesQueryRefundsItem extends DTO
{
    public int $amount_refunded;

    public GetCreditNotesPreviewLinesQueryRefundsItemPaymentRecordRefund $payment_record_refund;

    public string $refund;

    public Type21 $type;
}
