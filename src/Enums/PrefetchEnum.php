<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - checkout_financial_connections_payment_method_options.PrefetchItem
 * - financial_connections.session.PrefetchItem
 * - invoice_payment_method_options_us_bank_account_linked_account_options.PrefetchItem
 * - linked_account_options_common.PrefetchItem
 * - V1.Checkout.Sessions.Post.Payment_method_options.Us_bank_account.Financial_connections.PrefetchItem
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.PrefetchItem
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.PrefetchItem
 * - V1.FinancialConnections.Sessions.Post.PrefetchItem
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.PrefetchItem
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.PrefetchItem
 * - V1.LinkAccountSessions.Post.PrefetchItem
 * - V1.PaymentIntents.Post.Payment_method_options.Us_bank_account.Financial_connections.PrefetchItem
 * - and 7 more
 */
enum PrefetchEnum: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case Transactions = 'transactions';
}
