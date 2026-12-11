<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Indicates whether this object and its related objects have been redacted or not.
 *
 * Used by:
 * - verification_session_redaction.Status
 */
enum SessionRedactionEnum: string
{
    case Processing = 'processing';
    case Redacted = 'redacted';
    case Validated = 'validated';
}
