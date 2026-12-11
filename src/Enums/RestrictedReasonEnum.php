<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Set if a ReceivedCredit cannot be reversed.
 *
 * Used by:
 * - treasury_received_credits_resource_reversal_details.Restricted_reason
 * - treasury_received_debits_resource_reversal_details.Restricted_reason
 */
enum RestrictedReasonEnum: string
{
    case AlreadyReversed = 'already_reversed';
    case DeadlinePassed = 'deadline_passed';
    case NetworkRestricted = 'network_restricted';
    case Other = 'other';
    case SourceFlowRestricted = 'source_flow_restricted';
}
