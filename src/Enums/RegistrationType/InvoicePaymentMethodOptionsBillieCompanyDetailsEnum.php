<?php

declare(strict_types=1);

namespace StripeSDK\Enums\RegistrationType;

/**
 * Type of registration the company or entity holds in their registered country.
 *
 * Used by:
 * - invoice_payment_method_options_billie_company_details.Registration_type
 * - payment_flows_private_payment_methods_billie_payment_method_options_resource_company_details.Registration_type
 * - subscription_payment_method_options_billie_company_details.Registration_type
 */
enum InvoicePaymentMethodOptionsBillieCompanyDetailsEnum: string
{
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
