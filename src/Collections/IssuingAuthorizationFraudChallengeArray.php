<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\IssuingAuthorizationFraudChallenge;
use \TypedArray\TypedCollection;

final class IssuingAuthorizationFraudChallengeArray extends TypedCollection
{
    protected IssuingAuthorizationFraudChallenge $type;
}
