<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of challenge flow you requested for this 3DS Authentication.
 *
 * Used by:
 * - three_d_secure_standalone_resource_challenge_details.Type
 * - V1.ThreeDSecure.Authentications.Post.Flow_preference.Challenge.Type
 */
enum ChallengeDetailsEnum: string
{
    case Mandated = 'mandated';
    case Preferred = 'preferred';
}
