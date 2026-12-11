<?php

declare(strict_types=1);

namespace StripeSDK\Enums\DisabledReason;

/**
 * This is typed as an enum for consistency with `requirements.disabled_reason`, but it safe to assume `future_requirements.disabled_reason` is null because fields in `future_requirements` will never disable the account.
 *
 * Used by:
 * - account_capability_future_requirements.Disabled_reason
 * - account_capability_requirements.Disabled_reason
 */
enum CapabilityFutureRequirementsEnum: string
{
    case Other = 'other';
    case Pausedinactivity = 'paused.inactivity';
    case Pendingonboarding = 'pending.onboarding';
    case Pendingreview = 'pending.review';
    case PlatformDisabled = 'platform_disabled';
    case PlatformPaused = 'platform_paused';
    case Rejectedinactivity = 'rejected.inactivity';
    case Rejectedother = 'rejected.other';
    case RejectedunsupportedBusiness = 'rejected.unsupported_business';
    case RequirementsfieldsNeeded = 'requirements.fields_needed';
}
