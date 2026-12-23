<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\IssuingCardSpendingLimit;
use \TypedArray\TypedCollection;

final class IssuingCardAuthorizationControlsSpendingLimits extends TypedCollection
{
    protected IssuingCardSpendingLimit $type;
}
