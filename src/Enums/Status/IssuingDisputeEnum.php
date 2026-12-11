<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Current status of the dispute.
 *
 * Used by:
 * - issuing.dispute.Status
 * - V1.Issuing.Disputes.Get.Query.Status
 */
enum IssuingDisputeEnum: string
{
    case Expired = 'expired';
    case Lost = 'lost';
    case Submitted = 'submitted';
    case Unsubmitted = 'unsubmitted';
    case Won = 'won';
}
