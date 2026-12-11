<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PreferredLanguage;

/**
 * Preferred language of the Bancontact authorization page that the customer is redirected to.
 *
 * Used by:
 * - invoice_payment_method_options_bancontact.Preferred_language
 * - payment_method_details_bancontact.Preferred_language
 * - payment_method_details_payment_record_bancontact.Preferred_language
 * - payment_method_options_bancontact.Preferred_language
 * - setup_attempt_payment_method_details_bancontact.Preferred_language
 * - setup_attempt_payment_method_details_sofort.Preferred_language
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Bancontact.Preferred_language
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Bancontact.Preferred_language
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Bancontact.Preferred_language
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Bancontact.Preferred_language
 * - V1.PaymentIntents.Post.Payment_method_options.Bancontact.Preferred_language
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Bancontact.Preferred_language
 * - and 3 more
 */
enum OptionsBancontactEnum: string
{
    case De = 'de';
    case En = 'en';
    case Fr = 'fr';
    case Nl = 'nl';
}
