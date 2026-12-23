<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AddressPostalCodeCheck2: string
{
    case MatchModel = 'match';
    case Mismatch = 'mismatch';
    case NotProvided = 'not_provided';
}
