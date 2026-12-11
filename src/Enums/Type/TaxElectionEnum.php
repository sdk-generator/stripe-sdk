<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the election for the state sales tax registration.
 *
 * Used by:
 * - tax_product_registrations_resource_country_options_us_state_sales_tax_election.Type
 * - V1.Tax.Registrations.Post.Country_options.Us.State_sales_tax.ElectionsItem.Type
 */
enum TaxElectionEnum: string
{
    case LocalUseTax = 'local_use_tax';
    case SimplifiedSellersUseTax = 'simplified_sellers_use_tax';
    case SingleLocalUseTax = 'single_local_use_tax';
}
