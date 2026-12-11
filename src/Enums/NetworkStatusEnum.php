<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The status of the mandate on the Bacs network. Can be one of `pending`, `revoked`, `refused`, or `accepted`.
 *
 * Used by:
 * - mandate_bacs_debit.Network_status
 * - V1.Sources.Post.Mandate.Acceptance.Status
 * - V1.Sources.BySource.Post.Mandate.Acceptance.Status
 */
enum NetworkStatusEnum: string
{
    case Accepted = 'accepted';
    case Pending = 'pending';
    case Refused = 'refused';
    case Revoked = 'revoked';
}
