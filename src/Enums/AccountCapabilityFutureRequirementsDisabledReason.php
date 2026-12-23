<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountCapabilityFutureRequirementsDisabledReason: string
{
    case Other = 'other';
    case PausedInactivity = 'paused.inactivity';
    case PendingOnboarding = 'pending.onboarding';
    case PendingReview = 'pending.review';
    case PlatformDisabled = 'platform_disabled';
    case PlatformPaused = 'platform_paused';
    case RejectedInactivity = 'rejected.inactivity';
    case RejectedOther = 'rejected.other';
    case RejectedUnsupportedBusiness = 'rejected.unsupported_business';
    case RequirementsFieldsNeeded = 'requirements.fields_needed';
}
