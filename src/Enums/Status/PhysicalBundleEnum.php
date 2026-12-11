<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Whether this physical bundle can be used to create cards.
 *
 * Used by:
 * - issuing.physical_bundle.Status
 * - V1.Issuing.PhysicalBundles.Get.Query.Status
 */
enum PhysicalBundleEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Review = 'review';
}
