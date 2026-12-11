<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TaxBehavior;

/**
 * Whether this tax is inclusive or exclusive.
 *
 * Used by:
 * - billing_bill_resource_invoicing_taxes_tax.Tax_behavior
 * - tax.calculation_line_item.Tax_behavior
 * - tax.transaction_line_item.Tax_behavior
 * - tax_product_resource_tax_calculation_shipping_cost.Tax_behavior
 * - tax_product_resource_tax_transaction_shipping_cost.Tax_behavior
 * - V1.Tax.Calculations.Post.Line_itemsItem.Tax_behavior
 * - V1.Tax.Calculations.Post.Shipping_cost.Tax_behavior
 */
enum TaxesTaxEnum: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
