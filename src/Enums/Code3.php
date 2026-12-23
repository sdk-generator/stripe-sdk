<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Code3: string
{
    case EmailUnverifiedOther = 'email_unverified_other';
    case EmailVerificationDeclined = 'email_verification_declined';
}
