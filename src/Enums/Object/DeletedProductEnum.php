<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_product.Object
 * - product.Object
 */
enum DeletedProductEnum: string
{
    case Product = 'product';
}
