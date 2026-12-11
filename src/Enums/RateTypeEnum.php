<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates the type of tax rate applied to the taxable amount. This value can be `null` when no tax applies to the location. This field is only present for TaxRates created by Stripe Tax.
 *
 * Used by:
 * - tax_product_resource_tax_rate_details.Rate_type
 * - tax_rate.Rate_type
 */
enum RateTypeEnum: string
{
    case FlatAmount = 'flat_amount';
    case Percentage = 'percentage';
}
