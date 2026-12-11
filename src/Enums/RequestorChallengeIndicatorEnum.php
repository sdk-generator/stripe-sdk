<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The indicator provided to the issuer by Stripe in the AReq that indicates whether a challenge is requested for this Authentication. This indicator should match the flow_preference you specified but may be overridden (for compliance reasons for example).
 *
 * Used by:
 * - three_d_secure_standalone_resource_outcome_details.Requestor_challenge_indicator
 */
enum RequestorChallengeIndicatorEnum: string
{
    case Value01 = '01';
    case Value02 = '02';
    case Value03 = '03';
    case Value04 = '04';
    case Value05 = '05';
    case Value06 = '06';
}
