<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Code;

/**
 * A short machine-readable string giving the reason for the verification failure.
 *
 * Used by:
 * - gelato_phone_report_error.Code
 */
enum PhoneReportErrorEnum: string
{
    case PhoneUnverifiedOther = 'phone_unverified_other';
    case PhoneVerificationDeclined = 'phone_verification_declined';
}
