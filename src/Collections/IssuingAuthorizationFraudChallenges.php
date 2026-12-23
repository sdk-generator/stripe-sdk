<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingAuthorizationFraudChallenge;
use \TypedArray\TypedCollection;

final class IssuingAuthorizationFraudChallenges extends TypedCollection
{
    protected IssuingAuthorizationFraudChallenge $type;
}
