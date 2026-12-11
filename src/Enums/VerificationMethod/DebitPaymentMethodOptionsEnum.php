<?php

declare(strict_types=1);

namespace StripeSDK\Enums\VerificationMethod;

/**
 * Bank account verification method. The default value is `automatic`.
 *
 * Used by:
 * - checkout_acss_debit_payment_method_options.Verification_method
 * - invoice_payment_method_options_acss_debit.Verification_method
 * - invoice_payment_method_options_us_bank_account.Verification_method
 * - payment_intent_payment_method_options_acss_debit.Verification_method
 * - payment_intent_payment_method_options_us_bank_account.Verification_method
 * - payment_intent_type_specific_payment_method_options_client.Verification_method
 * - setup_intent_payment_method_options_acss_debit.Verification_method
 * - setup_intent_payment_method_options_us_bank_account.Verification_method
 * - setup_intent_type_specific_payment_method_options_client.Verification_method
 * - V1.Checkout.Sessions.Post.Payment_method_options.Acss_debit.Verification_method
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Acss_debit.Verification_method
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Us_bank_account.Verification_method
 * - and 22 more
 */
enum DebitPaymentMethodOptionsEnum: string
{
    case Automatic = 'automatic';
    case Instant = 'instant';
    case Microdeposits = 'microdeposits';
}
