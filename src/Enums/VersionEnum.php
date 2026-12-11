<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The version of 3D Secure that was used.
 *
 * Used by:
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_three_d_secure.Version
 * - three_d_secure_details.Version
 * - three_d_secure_details_charge.Version
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Three_d_secure.Version
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Version
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Version
 * - V1.SetupIntents.Post.Payment_method_options.Card.Three_d_secure.Version
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Version
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Version
 */
enum VersionEnum: string
{
    case Value102 = '1.0.2';
    case Value210 = '2.1.0';
    case Value220 = '2.2.0';
    case Value230 = '2.3.0';
    case Value231 = '2.3.1';
}
