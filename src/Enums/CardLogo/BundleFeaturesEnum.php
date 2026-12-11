<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CardLogo;

/**
 * The policy for how to use card logo images in a card design with this physical bundle.
 *
 * Used by:
 * - issuing_physical_bundle_features.Card_logo
 * - issuing_physical_bundle_features.Carrier_text
 * - issuing_physical_bundle_features.Second_line
 */
enum BundleFeaturesEnum: string
{
    case Optional = 'optional';
    case Required = 'required';
    case Unsupported = 'unsupported';
}
