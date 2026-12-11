<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of the action performed by the reader.
 *
 * Used by:
 * - terminal_reader_reader_resource_reader_action.Status
 */
enum ReaderActionEnum: string
{
    case Failed = 'failed';
    case InProgress = 'in_progress';
    case Succeeded = 'succeeded';
}
