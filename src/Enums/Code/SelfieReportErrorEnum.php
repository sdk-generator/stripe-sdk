<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Code;

/**
 * A short machine-readable string giving the reason for the verification failure.
 *
 * Used by:
 * - gelato_selfie_report_error.Code
 */
enum SelfieReportErrorEnum: string
{
    case SelfieDocumentMissingPhoto = 'selfie_document_missing_photo';
    case SelfieFaceMismatch = 'selfie_face_mismatch';
    case SelfieManipulated = 'selfie_manipulated';
    case SelfieUnverifiedOther = 'selfie_unverified_other';
}
