<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\CreditNotes\Preview\Get\Query\Refunds;

enum ItemType: string
{
    case PaymentRecordRefund = 'payment_record_refund';
    case Refund = 'refund';
}
