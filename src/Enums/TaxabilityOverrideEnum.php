<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The taxability override used for taxation.
 *
 * Used by:
 * - tax_product_resource_customer_details.Taxability_override
 * - V1.Tax.Calculations.Post.Customer_details.Taxability_override
 */
enum TaxabilityOverrideEnum: string
{
    case CustomerExempt = 'customer_exempt';
    case None = 'none';
    case ReverseCharge = 'reverse_charge';
}
