<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - tax.calculation_line_item.Object
 */
enum CalculationLineItemEnum: string
{
    case TaxcalculationLineItem = 'tax.calculation_line_item';
}
