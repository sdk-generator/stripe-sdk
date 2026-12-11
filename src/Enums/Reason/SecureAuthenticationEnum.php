<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * The reason for invoking this 3DS Authentication.
 *
 * Used by:
 * - three_d_secure.authentication.Reason
 * - V1.ThreeDSecure.Authentications.Post.Reason
 */
enum SecureAuthenticationEnum: string
{
    case CardholderAuthentication = 'cardholder_authentication';
    case IssuerRequested = 'issuer_requested';
    case LiabilityShift = 'liability_shift';
    case ProcessingCosts = 'processing_costs';
    case RegulatoryCompliance = 'regulatory_compliance';
}
