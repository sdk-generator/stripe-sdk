<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The current status of a dispute. Possible values include:`warning_needs_response`, `warning_under_review`, `warning_closed`, `needs_response`, `under_review`, `won`, `lost`, or `prevented`.
 *
 * Used by:
 * - dispute.Status
 */
enum DisputeEnum: string
{
    case Lost = 'lost';
    case NeedsResponse = 'needs_response';
    case Prevented = 'prevented';
    case UnderReview = 'under_review';
    case WarningClosed = 'warning_closed';
    case WarningNeedsResponse = 'warning_needs_response';
    case WarningUnderReview = 'warning_under_review';
    case Won = 'won';
}
