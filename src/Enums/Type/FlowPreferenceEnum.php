<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of flow you requested for this 3DS Authentication.
 *
 * Used by:
 * - three_d_secure_standalone_resource_flow_preference.Type
 * - V1.ThreeDSecure.Authentications.Post.Flow_preference.Type
 */
enum FlowPreferenceEnum: string
{
    case Challenge = 'challenge';
    case DataShare = 'data_share';
    case Frictionless = 'frictionless';
}
