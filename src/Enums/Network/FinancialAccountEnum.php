<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The rails used to send funds.
 *
 * Used by:
 * - outbound_payments_payment_method_details_financial_account.Network
 * - outbound_transfers_payment_method_details_financial_account.Network
 * - received_payment_method_details_financial_account.Network
 */
enum FinancialAccountEnum: string
{
    case Stripe = 'stripe';
}
