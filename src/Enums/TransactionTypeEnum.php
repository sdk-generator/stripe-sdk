<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Transaction type of the mandate.
 *
 * Used by:
 * - checkout_acss_debit_mandate_options.Transaction_type
 * - invoice_payment_method_options_acss_debit_mandate_options.Transaction_type
 * - mandate_acss_debit.Transaction_type
 * - payment_intent_payment_method_options_mandate_options_acss_debit.Transaction_type
 * - setup_intent_payment_method_options_mandate_options_acss_debit.Transaction_type
 * - V1.Checkout.Sessions.Post.Payment_method_options.Acss_debit.Mandate_options.Transaction_type
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Acss_debit.Mandate_options.Transaction_type
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Acss_debit.Mandate_options.Transaction_type
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Acss_debit.Mandate_options.Transaction_type
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Acss_debit.Mandate_options.Transaction_type
 * - V1.PaymentIntents.Post.Payment_method_options.Acss_debit.Mandate_options.Transaction_type
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Acss_debit.Mandate_options.Transaction_type
 * - and 6 more
 */
enum TransactionTypeEnum: string
{
    case Business = 'business';
    case Personal = 'personal';
}
