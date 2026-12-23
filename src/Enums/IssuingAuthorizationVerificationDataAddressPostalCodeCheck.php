<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingAuthorizationVerificationDataAddressPostalCodeCheck: string
{
    case MatchModel = 'match';
    case Mismatch = 'mismatch';
    case NotProvided = 'not_provided';
}
