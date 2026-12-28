<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingCardholderRequirementsDisabledReason: string
{
    case Listed = 'listed';
    case RejectedListed = 'rejected.listed';
    case RequirementsPastDue = 'requirements.past_due';
    case UnderReview = 'under_review';
}
