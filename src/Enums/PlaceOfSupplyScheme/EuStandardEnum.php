<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PlaceOfSupplyScheme;

/**
 * Place of supply scheme used in an EU standard registration.
 *
 * Used by:
 * - tax_product_registrations_resource_country_options_eu_standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.At.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Be.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Bg.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Cy.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Cz.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.De.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Dk.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Ee.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Es.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Fi.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Fr.Standard.Place_of_supply_scheme
 * - and 16 more
 */
enum EuStandardEnum: string
{
    case InboundGoods = 'inbound_goods';
    case SmallSeller = 'small_seller';
    case Standard = 'standard';
}
