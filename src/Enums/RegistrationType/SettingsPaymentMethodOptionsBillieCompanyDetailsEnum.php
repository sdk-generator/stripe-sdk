<?php

declare(strict_types=1);

namespace StripeSDK\Enums\RegistrationType;

/**
 * Used by:
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Billie.Company_details.Registration_type
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Billie.Company_details.Registration_type
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Billie.Company_details.Registration_type
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Billie.Company_details.Registration_type
 * - V1.PaymentIntents.Post.Payment_method_options.Billie.Company_details.Registration_type
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Billie.Company_details.Registration_type
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Billie.Company_details.Registration_type
 * - V1.Subscriptions.Post.Payment_settings.Payment_method_options.Billie.Company_details.Registration_type
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Billie.Company_details.Registration_type
 */
enum SettingsPaymentMethodOptionsBillieCompanyDetailsEnum: string
{
    case Empty_ = '';
    case ChEin = 'ch_ein';
    case DeHrb = 'de_hrb';
    case DkCvr = 'dk_cvr';
    case EsCif = 'es_cif';
    case FiTunnus = 'fi_tunnus';
    case FrSiren = 'fr_siren';
    case FrSiret = 'fr_siret';
    case ItRea = 'it_rea';
    case NlKvk = 'nl_kvk';
    case NoOrgNumber = 'no_org_number';
    case NoPno = 'no_pno';
    case SeOrgNumber = 'se_org_number';
    case SePno = 'se_pno';
    case UkCrn = 'uk_crn';
}
