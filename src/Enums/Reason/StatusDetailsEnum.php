<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * The reason why the invoice is uncollectible.
 *
 * Used by:
 * - invoices_resource_uncollectible_status_details.Reason
 */
enum StatusDetailsEnum: string
{
    case MaxPaymentAttempts = 'max_payment_attempts';
    case PaymentNotReceived = 'payment_not_received';
    case SubscriptionCanceled = 'subscription_canceled';
    case SubscriptionPaused = 'subscription_paused';
    case UserForgiven = 'user_forgiven';
}
