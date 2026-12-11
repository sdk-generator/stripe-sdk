<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Code;

/**
 * A short machine-readable string giving the reason for the verification failure.
 *
 * Used by:
 * - gelato_id_number_report_error.Code
 */
enum NumberReportErrorEnum: string
{
    case IdNumberInsufficientDocumentData = 'id_number_insufficient_document_data';
    case IdNumberMismatch = 'id_number_mismatch';
    case IdNumberUnverifiedOther = 'id_number_unverified_other';
}
