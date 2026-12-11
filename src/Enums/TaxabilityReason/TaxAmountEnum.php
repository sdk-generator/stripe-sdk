<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TaxabilityReason;

/**
 * The reasoning behind this tax, for example, if the product is tax exempt. The possible values for this field may be extended as new tax rules are supported.
 *
 * Used by:
 * - line_items_tax_amount.Taxability_reason
 * - tax_product_resource_line_item_tax_breakdown.Taxability_reason
 * - tax_product_resource_tax_breakdown.Taxability_reason
 * - V1.Invoices.ByInvoice.AddLines.Post.LinesItem.Tax_amountsItem.Taxability_reason
 * - V1.Invoices.ByInvoice.Lines.ByLineItemId.Post.Tax_amountsItem.Taxability_reason
 * - V1.Invoices.ByInvoice.UpdateLines.Post.LinesItem.Tax_amountsItem.Taxability_reason
 */
enum TaxAmountEnum: string
{
    case CustomerExempt = 'customer_exempt';
    case NotCollecting = 'not_collecting';
    case NotSubjectToTax = 'not_subject_to_tax';
    case NotSupported = 'not_supported';
    case PortionProductExempt = 'portion_product_exempt';
    case PortionReducedRated = 'portion_reduced_rated';
    case PortionStandardRated = 'portion_standard_rated';
    case ProductExempt = 'product_exempt';
    case ProductExemptHoliday = 'product_exempt_holiday';
    case ProportionallyRated = 'proportionally_rated';
    case ReducedRated = 'reduced_rated';
    case ReverseCharge = 'reverse_charge';
    case StandardRated = 'standard_rated';
    case TaxableBasisReduced = 'taxable_basis_reduced';
    case ZeroRated = 'zero_rated';
}
