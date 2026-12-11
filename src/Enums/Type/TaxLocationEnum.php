<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of tax location to be defined. Currently the only option is `performance`.
 *
 * Used by:
 * - tax.location.Type
 * - V1.Tax.Locations.Get.Query.Type
 * - V1.Tax.Locations.Post.Type
 */
enum TaxLocationEnum: string
{
    case Performance = 'performance';
}
