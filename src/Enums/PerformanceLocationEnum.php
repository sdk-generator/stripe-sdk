<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Describes whether a performance location is required for a successful tax calculation with a tax code.
 *
 * Used by:
 * - tax_code_requirements.Performance_location
 */
enum PerformanceLocationEnum: string
{
    case Optional = 'optional';
    case Required = 'required';
}
