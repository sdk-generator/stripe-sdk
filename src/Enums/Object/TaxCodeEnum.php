<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - tax_code.Object
 */
enum TaxCodeEnum: string
{
    case TaxCode = 'tax_code';
}
