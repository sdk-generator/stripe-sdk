<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Code;

/**
 * A short machine-readable string giving the reason for the verification failure.
 *
 * Used by:
 * - gelato_email_report_error.Code
 */
enum EmailReportErrorEnum: string
{
    case EmailUnverifiedOther = 'email_unverified_other';
    case EmailVerificationDeclined = 'email_verification_declined';
}
