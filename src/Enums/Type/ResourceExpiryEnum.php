<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - three_d_secure_standalone_resource_expiry.Type
 * - V1.ThreeDSecure.Authentications.Post.Future_usage.Installment.Expiry.Type
 * - V1.ThreeDSecure.Authentications.Post.Future_usage.Recurring.Expiry.Type
 */
enum ResourceExpiryEnum: string
{
    case Date = 'date';
    case Never_ = 'never';
}
