<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of future usage declared for this 3DS Authentication.
 *
 * Used by:
 * - three_d_secure_standalone_resource_future_usage.Type
 * - V1.ThreeDSecure.Authentications.Post.Future_usage.Type
 */
enum FutureUsageEnum: string
{
    case CardOnFile = 'card_on_file';
    case Installment = 'installment';
    case Recurring = 'recurring';
}
