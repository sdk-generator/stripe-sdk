<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of this `document` check.
 *
 * Used by:
 * - gelato_document_report.Status
 * - gelato_email_report.Status
 * - gelato_id_number_report.Status
 * - gelato_phone_report.Status
 * - gelato_selfie_report.Status
 */
enum DocumentReportEnum: string
{
    case Unverified = 'unverified';
    case Verified = 'verified';
}
