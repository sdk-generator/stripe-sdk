<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Code;

/**
 * A short machine-readable string giving the reason for the verification failure.
 *
 * Used by:
 * - gelato_document_report_error.Code
 */
enum DocumentReportErrorEnum: string
{
    case DocumentExpired = 'document_expired';
    case DocumentTypeNotSupported = 'document_type_not_supported';
    case DocumentUnverifiedOther = 'document_unverified_other';
}
