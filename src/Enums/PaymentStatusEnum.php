<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The payment status of the Checkout Session, one of `paid`, `unpaid`, or `no_payment_required`.
 * You can use this value to decide when to fulfill your customer's order.
 *
 * Used by:
 * - checkout.session.Payment_status
 */
enum PaymentStatusEnum: string
{
    case NoPaymentRequired = 'no_payment_required';
    case Paid = 'paid';
    case Unpaid = 'unpaid';
}
