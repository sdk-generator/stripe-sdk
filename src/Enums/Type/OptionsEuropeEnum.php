<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of registration in an EU country.
 *
 * Used by:
 * - tax_product_registrations_resource_country_options_europe.Type
 * - tax_product_registrations_resource_country_options_spain.Type
 * - V1.Tax.Registrations.Post.Country_options.At.Type
 * - V1.Tax.Registrations.Post.Country_options.Be.Type
 * - V1.Tax.Registrations.Post.Country_options.Bg.Type
 * - V1.Tax.Registrations.Post.Country_options.Cy.Type
 * - V1.Tax.Registrations.Post.Country_options.Cz.Type
 * - V1.Tax.Registrations.Post.Country_options.De.Type
 * - V1.Tax.Registrations.Post.Country_options.Dk.Type
 * - V1.Tax.Registrations.Post.Country_options.Ee.Type
 * - V1.Tax.Registrations.Post.Country_options.Es.Type
 * - V1.Tax.Registrations.Post.Country_options.Fi.Type
 * - and 17 more
 */
enum OptionsEuropeEnum: string
{
    case Ioss = 'ioss';
    case OssNonUnion = 'oss_non_union';
    case OssUnion = 'oss_union';
    case Standard = 'standard';
}
