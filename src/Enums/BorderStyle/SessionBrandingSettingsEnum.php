<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BorderStyle;

/**
 * The border style for the Checkout Session. Must be one of `rounded`, `rectangular`, or `pill`.
 *
 * Used by:
 * - payment_pages_checkout_session_branding_settings.Border_style
 */
enum SessionBrandingSettingsEnum: string
{
    case Pill = 'pill';
    case Rectangular = 'rectangular';
    case Rounded = 'rounded';
}
