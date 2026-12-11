<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of image for the icon. Must be one of `file` or `url`.
 *
 * Used by:
 * - payment_pages_checkout_session_branding_settings_icon.Type
 * - payment_pages_checkout_session_branding_settings_logo.Type
 * - V1.Checkout.Sessions.Post.Branding_settings.Icon.Type
 * - V1.Checkout.Sessions.Post.Branding_settings.Logo.Type
 */
enum SettingsIconEnum: string
{
    case File = 'file';
    case Url = 'url';
}
