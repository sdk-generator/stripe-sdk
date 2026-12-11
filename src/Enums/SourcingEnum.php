<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates whether the jurisdiction was determined by the origin (merchant's address) or destination (customer's address).
 *
 * Used by:
 * - tax_product_resource_line_item_tax_breakdown.Sourcing
 */
enum SourcingEnum: string
{
    case Destination = 'destination';
    case Origin = 'origin';
    case Performance = 'performance';
}
