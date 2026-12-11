<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PlaceOfSupplyScheme;

/**
 * Place of supply scheme used in an Default standard registration.
 *
 * Used by:
 * - tax_product_registrations_resource_country_options_default_standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Ae.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Al.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Ao.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Au.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Aw.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Ba.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Bb.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Bd.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Bf.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Bh.Standard.Place_of_supply_scheme
 * - V1.Tax.Registrations.Post.Country_options.Bs.Standard.Place_of_supply_scheme
 * - and 19 more
 */
enum DefaultStandardEnum: string
{
    case InboundGoods = 'inbound_goods';
    case Standard = 'standard';
}
