<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of behavior when the trial offer ends.
 *
 * Used by:
 * - product_catalog_impl_endpoints_trial_offer_resource_trial_offer_end_behavior.Type
 */
enum EndBehaviorEnum: string
{
    case Transition = 'transition';
}
