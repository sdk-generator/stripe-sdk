<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the registration. This field is present for convenience and can be deduced from `active_from` and `expires_at`.
 *
 * Used by:
 * - tax.registration.Status
 */
enum TaxRegistrationEnum: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Scheduled = 'scheduled';
}
