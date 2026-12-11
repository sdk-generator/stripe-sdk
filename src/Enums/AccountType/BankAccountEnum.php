<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AccountType;

/**
 * Used by:
 * - checkout_financial_connections_payment_method_options_filters.Account_subcategoriesItem
 * - inbound_transfers_payment_method_details_us_bank_account.Account_type
 * - invoice_payment_method_options_us_bank_account_linked_account_options_filters.Account_subcategoriesItem
 * - outbound_payments_payment_method_details_us_bank_account.Account_type
 * - outbound_transfers_payment_method_details_us_bank_account.Account_type
 * - payment_flows_private_payment_methods_financial_connections_common_linked_account_options_filters.Account_subcategoriesItem
 * - payment_method_details_payment_record_us_bank_account.Account_type
 * - payment_method_details_us_bank_account.Account_type
 * - payment_method_us_bank_account.Account_type
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.Filters.Account_subcategoriesItem
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.Filters.Account_subcategoriesItem
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Us_bank_account.Financial_connections.Filters.Account_subcategoriesItem
 * - and 19 more
 */
enum BankAccountEnum: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
