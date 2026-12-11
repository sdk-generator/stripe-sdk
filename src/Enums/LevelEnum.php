<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates the level of the jurisdiction imposing the tax.
 *
 * Used by:
 * - tax_product_resource_jurisdiction.Level
 */
enum LevelEnum: string
{
    case City = 'city';
    case Country = 'country';
    case County = 'county';
    case District = 'district';
    case State = 'state';
}
