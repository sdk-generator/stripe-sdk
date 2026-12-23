<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Refunds;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Refunds\Item\PaymentRecordRefund;
use \StripeSDK\Enums\V1\CreditNotes\Preview\Lines\Get\Query\Refunds\ItemType;

final class Item extends DTO
{
    public int $amount_refunded;

    public PaymentRecordRefund $payment_record_refund;

    public string $refund;

    public ItemType $type;
}
