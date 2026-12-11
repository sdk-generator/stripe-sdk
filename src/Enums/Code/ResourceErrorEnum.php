<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Code;

/**
 * The code of the error that occurred when validating the current amount details.
 *
 * Used by:
 * - payment_flows_amount_details_resource_error.Code
 */
enum ResourceErrorEnum: string
{
    case AmountDetailsAmountMismatch = 'amount_details_amount_mismatch';
    case AmountDetailsTaxShippingDiscountGreaterThanAmount = 'amount_details_tax_shipping_discount_greater_than_amount';
}
