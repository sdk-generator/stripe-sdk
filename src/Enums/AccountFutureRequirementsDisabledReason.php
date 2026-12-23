<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountFutureRequirementsDisabledReason: string
{
    case ActionRequiredRequestedCapabilities = 'action_required.requested_capabilities';
    case Listed = 'listed';
    case Other = 'other';
    case PlatformPaused = 'platform_paused';
    case RejectedFraud = 'rejected.fraud';
    case RejectedIncompleteVerification = 'rejected.incomplete_verification';
    case RejectedListed = 'rejected.listed';
    case RejectedOther = 'rejected.other';
    case RejectedPlatformFraud = 'rejected.platform_fraud';
    case RejectedPlatformOther = 'rejected.platform_other';
    case RejectedPlatformTermsOfService = 'rejected.platform_terms_of_service';
    case RejectedTermsOfService = 'rejected.terms_of_service';
    case RequirementsPastDue = 'requirements.past_due';
    case RequirementsPendingVerification = 'requirements.pending_verification';
    case UnderReview = 'under_review';
}
