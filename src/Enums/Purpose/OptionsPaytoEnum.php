<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Purpose;

/**
 * The purpose for which payments are made. Has a default value based on your merchant category code.
 *
 * Used by:
 * - invoice_mandate_options_payto.Purpose
 * - mandate_options_payto.Purpose
 * - mandate_payto.Purpose
 * - payment_intent_payment_method_options_mandate_options_payto.Purpose
 * - setup_intent_payment_method_options_mandate_options_payto.Purpose
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Payto.Mandate_options.Purpose
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Payto.Mandate_options.Purpose
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Payto.Mandate_options.Purpose
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Payto.Mandate_options.Purpose
 * - V1.Subscriptions.Post.Payment_settings.Payment_method_options.Payto.Mandate_options.Purpose
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Payto.Mandate_options.Purpose
 */
enum OptionsPaytoEnum: string
{
    case DependantSupport = 'dependant_support';
    case Government = 'government';
    case Loan = 'loan';
    case Mortgage = 'mortgage';
    case Other = 'other';
    case Pension = 'pension';
    case Personal = 'personal';
    case Retail = 'retail';
    case Salary = 'salary';
    case Tax = 'tax';
    case Utility = 'utility';
}
