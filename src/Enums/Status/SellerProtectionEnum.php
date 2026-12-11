<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Indicates whether the transaction is eligible for PayPal's seller protection.
 *
 * Used by:
 * - paypal_seller_protection.Status
 */
enum SellerProtectionEnum: string
{
    case Eligible = 'eligible';
    case NotEligible = 'not_eligible';
    case PartiallyEligible = 'partially_eligible';
}
