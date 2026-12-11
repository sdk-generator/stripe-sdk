<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TaxBehavior;

/**
 * Default [tax behavior](https://stripe.com/docs/tax/products-prices-tax-categories-tax-behavior#tax-behavior) used to specify whether the price is considered inclusive of taxes or exclusive of taxes. If the item's price has a tax behavior set, it will take precedence over the default tax behavior.
 *
 * Used by:
 * - tax_product_resource_tax_settings_defaults.Tax_behavior
 * - V1.Tax.Settings.Post.Defaults.Tax_behavior
 */
enum SettingsDefaultsEnum: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case InferredByCurrency = 'inferred_by_currency';
}
