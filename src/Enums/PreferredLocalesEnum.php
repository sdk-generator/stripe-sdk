<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - issuing.cardholder.Preferred_localesItem
 * - V1.Issuing.Cardholders.Post.Preferred_localesItem
 * - V1.Issuing.Cardholders.ByCardholder.Post.Preferred_localesItem
 */
enum PreferredLocalesEnum: string
{
    case De = 'de';
    case En = 'en';
    case Es = 'es';
    case Fr = 'fr';
    case It = 'it';
}
