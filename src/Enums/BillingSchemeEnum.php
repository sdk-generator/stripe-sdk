<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Describes how to compute the price per period. Either `per_unit` or `tiered`. `per_unit` indicates that the fixed amount (specified in `amount`) will be charged per unit in `quantity` (for plans with `usage_type=licensed`), or per unit of total usage (for plans with `usage_type=metered`). `tiered` indicates that the unit pricing will be computed using a tiering strategy as defined using the `tiers` and `tiers_mode` attributes.
 *
 * Used by:
 * - plan.Billing_scheme
 * - price.Billing_scheme
 * - V1.Plans.Post.Billing_scheme
 * - V1.Prices.Post.Billing_scheme
 */
enum BillingSchemeEnum: string
{
    case PerUnit = 'per_unit';
    case Tiered = 'tiered';
}
