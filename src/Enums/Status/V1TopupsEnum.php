<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Used by:
 * - V1.Topups.Get.Query.Status
 */
enum V1TopupsEnum: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Pending = 'pending';
    case Succeeded = 'succeeded';
}
