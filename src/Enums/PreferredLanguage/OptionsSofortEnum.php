<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PreferredLanguage;

/**
 * Used by:
 * - V1.PaymentIntents.Post.Payment_method_options.Sofort.Preferred_language
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Sofort.Preferred_language
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Sofort.Preferred_language
 */
enum OptionsSofortEnum: string
{
    case Empty_ = '';
    case De = 'de';
    case En = 'en';
    case Es = 'es';
    case Fr = 'fr';
    case It = 'it';
    case Nl = 'nl';
    case Pl = 'pl';
}
