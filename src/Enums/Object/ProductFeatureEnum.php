<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_product_feature.Object
 * - product_feature.Object
 */
enum ProductFeatureEnum: string
{
    case ProductFeature = 'product_feature';
}
