<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of this Authentication.
 *
 * Used by:
 * - three_d_secure.authentication.Status
 * - V1.ThreeDSecure.Authentications.Get.Query.Status
 */
enum SecureAuthenticationEnum: string
{
    case Canceled = 'canceled';
    case Error = 'error';
    case Failed = 'failed';
    case RequiresChallenge = 'requires_challenge';
    case RequiresSubmission = 'requires_submission';
    case Succeeded = 'succeeded';
}
