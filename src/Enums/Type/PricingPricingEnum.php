<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the pricing details.
 *
 * Used by:
 * - billing_bill_resource_invoicing_pricing_pricing.Type
 */
enum PricingPricingEnum: string
{
    case PriceDetails = 'price_details';
}
