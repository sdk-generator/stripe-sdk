<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The entity that requested the exemption, either the acquiring merchant or the Issuing user.
 *
 * Used by:
 * - issuing_authorization_authentication_exemption.Claimed_by
 * - V1.TestHelpers.Issuing.Authorizations.Post.Verification_data.Authentication_exemption.Claimed_by
 */
enum ClaimedByEnum: string
{
    case Acquirer = 'acquirer';
    case Issuer = 'issuer';
}
