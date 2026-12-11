<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.InvoicePayments.Get.Query.Payment.Type
 */
enum PaymentsPaymentEnum: string
{
    case PaymentIntent = 'payment_intent';
    case PaymentRecord = 'payment_record';
}
