<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of registration in `country`.
 *
 * Used by:
 * - tax_product_registrations_resource_country_options_default.Type
 * - tax_product_registrations_resource_country_options_default_inbound_goods.Type
 * - V1.Tax.Registrations.Post.Country_options.Ae.Type
 * - V1.Tax.Registrations.Post.Country_options.Al.Type
 * - V1.Tax.Registrations.Post.Country_options.Ao.Type
 * - V1.Tax.Registrations.Post.Country_options.Au.Type
 * - V1.Tax.Registrations.Post.Country_options.Aw.Type
 * - V1.Tax.Registrations.Post.Country_options.Ba.Type
 * - V1.Tax.Registrations.Post.Country_options.Bb.Type
 * - V1.Tax.Registrations.Post.Country_options.Bd.Type
 * - V1.Tax.Registrations.Post.Country_options.Bf.Type
 * - V1.Tax.Registrations.Post.Country_options.Bh.Type
 * - and 20 more
 */
enum OptionsDefaultEnum: string
{
    case Standard = 'standard';
}
