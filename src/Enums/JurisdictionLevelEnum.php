<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The level of the jurisdiction that imposes this tax rate. Will be `null` for manually defined tax rates.
 *
 * Used by:
 * - tax_rate.Jurisdiction_level
 * - V1.Invoices.ByInvoice.AddLines.Post.LinesItem.Tax_amountsItem.Tax_rate_data.Jurisdiction_level
 * - V1.Invoices.ByInvoice.Lines.ByLineItemId.Post.Tax_amountsItem.Tax_rate_data.Jurisdiction_level
 * - V1.Invoices.ByInvoice.UpdateLines.Post.LinesItem.Tax_amountsItem.Tax_rate_data.Jurisdiction_level
 */
enum JurisdictionLevelEnum: string
{
    case City = 'city';
    case Country = 'country';
    case County = 'county';
    case District = 'district';
    case Multiple = 'multiple';
    case State = 'state';
}
