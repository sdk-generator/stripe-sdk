<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The lifecycle state of the pause operation.
 *
 * Used by:
 * - subscription_schedules_resource_pause_schedule_pause_status.Type
 */
enum PauseStatusEnum: string
{
    case Error = 'error';
    case Scheduled = 'scheduled';
    case Succeeded = 'succeeded';
}
