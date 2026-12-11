<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the payment method used in the OutboundPayment.
 *
 * Used by:
 * - outbound_payments_payment_method_details.Type
 * - outbound_transfers_payment_method_details.Type
 * - V1.Treasury.OutboundPayments.Post.Destination_payment_method_data.Type
 */
enum PaymentsPaymentMethodDetailsEnum: string
{
    case FinancialAccount = 'financial_account';
    case UsBankAccount = 'us_bank_account';
}
