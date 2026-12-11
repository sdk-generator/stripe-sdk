<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of trial offer duration.
 *
 * Used by:
 * - product_catalog_impl_endpoints_trial_offer_resource_trial_offer_duration.Type
 * - V1.ProductCatalog.TrialOffers.Post.Duration.Type
 */
enum OfferDurationEnum: string
{
    case Relative = 'relative';
}
