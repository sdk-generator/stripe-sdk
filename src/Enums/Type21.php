<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type21: string
{
    case PaymentRecordRefund = 'payment_record_refund';
    case Refund = 'refund';
}
