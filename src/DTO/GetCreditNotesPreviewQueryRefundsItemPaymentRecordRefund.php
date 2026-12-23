<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GetCreditNotesPreviewQueryRefundsItemPaymentRecordRefund extends DTO
{
    #[Required, Length(max: 5000)]
    public string $payment_record;

    #[Required, Length(max: 5000)]
    public string $refund_group;
}
