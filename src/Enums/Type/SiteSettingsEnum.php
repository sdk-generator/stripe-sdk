<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The status of your business's website.
 *
 * Used by:
 * - account_paypay_site_settings.Type
 * - V1.Accounts.Post.Settings.Paypay_payments.Site.Type
 * - V1.Accounts.ByAccount.Post.Settings.Paypay_payments.Site.Type
 */
enum SiteSettingsEnum: string
{
    case Accessible = 'accessible';
    case InDevelopment = 'in_development';
    case Restricted = 'restricted';
}
