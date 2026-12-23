<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post;

enum VerificationDataAddressPostalCodeCheck: string
{
    case MatchModel = 'match';
    case Mismatch = 'mismatch';
    case NotProvided = 'not_provided';
}
