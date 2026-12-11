<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Sex of the person in the document.
 *
 * Used by:
 * - gelato_document_report.Sex
 * - gelato_verified_outputs.Sex
 */
enum SexEnum: string
{
    case redacted = '[redacted]';
    case Female = 'female';
    case Male = 'male';
    case Unknown = 'unknown';
}
