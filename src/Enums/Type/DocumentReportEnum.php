<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of the document.
 *
 * Used by:
 * - gelato_document_report.Type
 * - gelato_report_document_options.Allowed_typesItem
 * - gelato_session_document_options.Allowed_typesItem
 * - V1.Identity.VerificationSessions.Post.Options.Document.Allowed_typesItem
 * - V1.Identity.VerificationSessions.BySession.Post.Options.Document.Allowed_typesItem
 */
enum DocumentReportEnum: string
{
    case DrivingLicense = 'driving_license';
    case IdCard = 'id_card';
    case Passport = 'passport';
}
