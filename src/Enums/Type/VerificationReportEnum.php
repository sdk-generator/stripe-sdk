<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of report.
 *
 * Used by:
 * - identity.verification_report.Type
 * - identity.verification_session.Type
 */
enum VerificationReportEnum: string
{
    case Document = 'document';
    case IdNumber = 'id_number';
    case VerificationFlow = 'verification_flow';
}
