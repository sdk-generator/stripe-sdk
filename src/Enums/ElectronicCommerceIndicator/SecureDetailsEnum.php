<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ElectronicCommerceIndicator;

/**
 * The Electronic Commerce Indicator (ECI). A protocol-level field
 * indicating what degree of authentication was performed.
 *
 * Used by:
 * - three_d_secure_details.Electronic_commerce_indicator
 * - three_d_secure_details_charge.Electronic_commerce_indicator
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Three_d_secure.Electronic_commerce_indicator
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Electronic_commerce_indicator
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Electronic_commerce_indicator
 * - V1.SetupIntents.Post.Payment_method_options.Card.Three_d_secure.Electronic_commerce_indicator
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Electronic_commerce_indicator
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Electronic_commerce_indicator
 */
enum SecureDetailsEnum: string
{
    case Value01 = '01';
    case Value02 = '02';
    case Value05 = '05';
    case Value06 = '06';
    case Value07 = '07';
}
