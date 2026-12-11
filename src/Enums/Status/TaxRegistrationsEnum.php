<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Used by:
 * - V1.Tax.Registrations.Get.Query.Status
 */
enum TaxRegistrationsEnum: string
{
    case Active = 'active';
    case All = 'all';
    case Expired = 'expired';
    case Scheduled = 'scheduled';
}
