<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of tax information.
 *
 * Used by:
 * - billing_bill_resource_invoicing_taxes_tax.Type
 */
enum TaxesTaxEnum: string
{
    case TaxRateDetails = 'tax_rate_details';
}
