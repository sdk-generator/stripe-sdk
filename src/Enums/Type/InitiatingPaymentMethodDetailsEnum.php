<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Polymorphic type matching the originating money movement's source. This can be an external account, a Stripe balance, or a FinancialAccount.
 *
 * Used by:
 * - treasury_shared_resource_initiating_payment_method_details_initiating_payment_method_details.Type
 */
enum InitiatingPaymentMethodDetailsEnum: string
{
    case Balance = 'balance';
    case FinancialAccount = 'financial_account';
    case IssuingCard = 'issuing_card';
    case Stripe = 'stripe';
    case UsBankAccount = 'us_bank_account';
}
