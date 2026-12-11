<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of this VerificationSession. [Learn more about the lifecycle of sessions](https://docs.stripe.com/identity/how-sessions-work).
 *
 * Used by:
 * - identity.verification_session.Status
 * - V1.Identity.VerificationSessions.Get.Query.Status
 */
enum VerificationSessionEnum: string
{
    case Canceled = 'canceled';
    case Processing = 'processing';
    case RequiresInput = 'requires_input';
    case Verified = 'verified';
}
