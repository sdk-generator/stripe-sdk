<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Defines if the tiering price should be `graduated` or `volume` based. In `volume`-based tiering, the maximum quantity within a period determines the per unit price. In `graduated` tiering, pricing can change as the quantity grows.
 *
 * Used by:
 * - plan.Tiers_mode
 * - price.Tiers_mode
 * - V1.Plans.Post.Tiers_mode
 * - V1.Prices.Post.Tiers_mode
 */
enum TiersModeEnum: string
{
    case Graduated = 'graduated';
    case Volume = 'volume';
}
