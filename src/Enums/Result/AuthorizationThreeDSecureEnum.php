<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Result;

/**
 * The outcome of the 3D Secure authentication request.
 *
 * Used by:
 * - issuing_authorization_three_d_secure.Result
 * - V1.TestHelpers.Issuing.Authorizations.Post.Verification_data.Three_d_secure.Result
 */
enum AuthorizationThreeDSecureEnum: string
{
    case AttemptAcknowledged = 'attempt_acknowledged';
    case Authenticated = 'authenticated';
    case Failed = 'failed';
    case Required = 'required';
}
