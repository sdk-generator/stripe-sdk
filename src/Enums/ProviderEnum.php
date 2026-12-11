<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The tax calculation provider used for location resolution. Defaults to `stripe` when not using a [third-party provider](/tax/third-party-apps).
 *
 * Used by:
 * - customer_tax.Provider
 * - tax_product_resource_tax_settings_defaults.Provider
 */
enum ProviderEnum: string
{
    case Anrok = 'anrok';
    case Avalara = 'avalara';
    case Sphere = 'sphere';
    case Stripe = 'stripe';
}
