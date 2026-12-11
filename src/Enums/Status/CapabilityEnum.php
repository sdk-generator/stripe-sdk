<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the capability.
 *
 * Used by:
 * - capability.Status
 */
enum CapabilityEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
    case Unrequested = 'unrequested';
}
