<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum VerificationSessionRedactionStatus: string
{
    case Processing = 'processing';
    case Redacted = 'redacted';
    case Validated = 'validated';
}
