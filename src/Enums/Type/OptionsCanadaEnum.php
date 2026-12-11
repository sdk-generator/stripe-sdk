<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of registration in Canada.
 *
 * Used by:
 * - tax_product_registrations_resource_country_options_canada.Type
 * - V1.Tax.Registrations.Post.Country_options.Ca.Type
 */
enum OptionsCanadaEnum: string
{
    case ProvinceStandard = 'province_standard';
    case Simplified = 'simplified';
    case Standard = 'standard';
}
