<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BorderStyle;

/**
 * Used by:
 * - V1.Checkout.Sessions.Post.Branding_settings.Border_style
 */
enum SessionsBrandingSettingsEnum: string
{
    case Empty_ = '';
    case Pill = 'pill';
    case Rectangular = 'rectangular';
    case Rounded = 'rounded';
}
