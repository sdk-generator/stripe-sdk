<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The exemption requested via 3DS and accepted by the issuer at authentication time.
 *
 * Used by:
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_three_d_secure.Exemption_indicator
 * - three_d_secure_details_charge.Exemption_indicator
 * - three_d_secure_standalone_resource_frictionless_details.Type
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Three_d_secure.Exemption_indicator
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Exemption_indicator
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Exemption_indicator
 * - V1.ThreeDSecure.Authentications.Post.Flow_preference.Frictionless.Type
 */
enum ExemptionIndicatorEnum: string
{
    case LowRisk = 'low_risk';
    case None = 'none';
}
