<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_discount.Object
 * - discount.Object
 */
enum DeletedDiscountEnum: string
{
    case Discount = 'discount';
}
