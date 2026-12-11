<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Whether this physical bundle is a standard Stripe offering or custom-made for you.
 *
 * Used by:
 * - issuing.physical_bundle.Type
 * - V1.Issuing.PhysicalBundles.Get.Query.Type
 */
enum PhysicalBundleEnum: string
{
    case Custom = 'custom';
    case Standard = 'standard';
}
