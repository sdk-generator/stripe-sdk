<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The lifecycle state of the resume operation.
 *
 * Used by:
 * - subscription_schedules_resource_pause_schedule_resume_status.Type
 */
enum ResumeStatusEnum: string
{
    case Error = 'error';
    case Pending = 'pending';
    case RequiresAction = 'requires_action';
    case Scheduled = 'scheduled';
    case Succeeded = 'succeeded';
}
