<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * The reason the payment was blocked by the merchant.
 *
 * Used by:
 * - insights_resources_payment_evaluation_merchant_blocked.Reason
 */
enum MerchantBlockedEnum: string
{
    case AuthenticationRequired = 'authentication_required';
    case BlockedForFraud = 'blocked_for_fraud';
    case InvalidPayment = 'invalid_payment';
    case Other = 'other';
}
