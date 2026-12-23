<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Refunds\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentRecordRefund extends DTO
{
    #[Required, Length(max: 5000)]
    public string $payment_record;

    #[Required, Length(max: 5000)]
    public string $refund_group;
}
