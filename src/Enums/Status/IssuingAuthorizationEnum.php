<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The current status of the authorization in its lifecycle.
 *
 * Used by:
 * - issuing.authorization.Status
 * - V1.Issuing.Authorizations.Get.Query.Status
 */
enum IssuingAuthorizationEnum: string
{
    case Closed = 'closed';
    case Expired = 'expired';
    case Pending = 'pending';
    case Reversed = 'reversed';
}
