<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PreferredLanguage;

/**
 * Preferred language of the SOFORT authorization page that the customer is redirected to. Can be one of `de`, `en`, `es`, `fr`, `it`, `nl`, or `pl`
 *
 * Used by:
 * - payment_method_details_payment_record_sofort.Preferred_language
 * - payment_method_details_sofort.Preferred_language
 * - payment_method_options_sofort.Preferred_language
 */
enum RecordSofortEnum: string
{
    case De = 'de';
    case En = 'en';
    case Es = 'es';
    case Fr = 'fr';
    case It = 'it';
    case Nl = 'nl';
    case Pl = 'pl';
}
