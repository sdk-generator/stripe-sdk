<?php

declare(strict_types=1);

namespace StripeSDK\Enums\DisabledReason;

/**
 * If `disabled_reason` is present, all cards will decline authorizations with `cardholder_verification_required` reason.
 *
 * Used by:
 * - issuing_cardholder_requirements.Disabled_reason
 */
enum CardholderRequirementsEnum: string
{
    case Listed = 'listed';
    case Rejectedlisted = 'rejected.listed';
    case RequirementspastDue = 'requirements.past_due';
    case UnderReview = 'under_review';
}
