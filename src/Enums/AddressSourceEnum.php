<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of customer address provided.
 *
 * Used by:
 * - tax_product_resource_customer_details.Address_source
 * - V1.Tax.Calculations.Post.Customer_details.Address_source
 */
enum AddressSourceEnum: string
{
    case Billing = 'billing';
    case Shipping = 'shipping';
}
