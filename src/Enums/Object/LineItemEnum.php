<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - line_item.Object
 */
enum LineItemEnum: string
{
    case LineItem = 'line_item';
}
