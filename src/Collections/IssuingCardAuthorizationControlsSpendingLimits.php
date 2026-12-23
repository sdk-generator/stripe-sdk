<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingCardSpendingLimit;
use \TypedArray\TypedCollection;

final class IssuingCardAuthorizationControlsSpendingLimits extends TypedCollection
{
    protected IssuingCardSpendingLimit $type;
}
