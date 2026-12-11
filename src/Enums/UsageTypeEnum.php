<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Configures how the quantity per period should be determined. Can be either `metered` or `licensed`. `licensed` automatically bills the `quantity` set when adding it to a subscription. `metered` aggregates the total usage based on usage records. Defaults to `licensed`.
 *
 * Used by:
 * - plan.Usage_type
 * - recurring.Usage_type
 * - V1.Plans.Post.Usage_type
 * - V1.Prices.Get.Query.Recurring.Usage_type
 * - V1.Prices.Post.Recurring.Usage_type
 */
enum UsageTypeEnum: string
{
    case Licensed = 'licensed';
    case Metered = 'metered';
}
