<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingAuthorizationVerificationDataCvcCheck: string
{
    case MatchModel = 'match';
    case Mismatch = 'mismatch';
    case NotProvided = 'not_provided';
}
