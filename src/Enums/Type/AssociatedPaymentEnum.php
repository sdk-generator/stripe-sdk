<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of payment object associated with this invoice payment.
 *
 * Used by:
 * - invoices_payments_invoice_payment_associated_payment.Type
 */
enum AssociatedPaymentEnum: string
{
    case Charge = 'charge';
    case PaymentIntent = 'payment_intent';
    case PaymentRecord = 'payment_record';
}
