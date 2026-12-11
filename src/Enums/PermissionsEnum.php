<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - checkout_financial_connections_payment_method_options.PermissionsItem
 * - financial_connections.account.PermissionsItem
 * - financial_connections.session.PermissionsItem
 * - invoice_payment_method_options_us_bank_account_linked_account_options.PermissionsItem
 * - linked_account_options_common.PermissionsItem
 * - V1.Checkout.Sessions.Post.Payment_method_options.Us_bank_account.Financial_connections.PermissionsItem
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.PermissionsItem
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.PermissionsItem
 * - V1.FinancialConnections.Sessions.Post.PermissionsItem
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.PermissionsItem
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.PermissionsItem
 * - V1.LinkAccountSessions.Post.PermissionsItem
 * - and 8 more
 */
enum PermissionsEnum: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case PaymentMethod = 'payment_method';
    case Transactions = 'transactions';
}
