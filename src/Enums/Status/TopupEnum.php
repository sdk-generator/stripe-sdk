<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the top-up is either `canceled`, `failed`, `pending`, `reversed`, or `succeeded`.
 *
 * Used by:
 * - topup.Status
 */
enum TopupEnum: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Pending = 'pending';
    case Reversed = 'reversed';
    case Succeeded = 'succeeded';
}
