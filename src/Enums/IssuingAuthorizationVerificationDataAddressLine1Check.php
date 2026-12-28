<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingAuthorizationVerificationDataAddressLine1Check: string
{
    case MatchModel = 'match';
    case Mismatch = 'mismatch';
    case NotProvided = 'not_provided';
}
