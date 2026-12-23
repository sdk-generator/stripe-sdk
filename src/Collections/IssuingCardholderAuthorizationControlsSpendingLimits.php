<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\IssuingCardholderSpendingLimit;
use \TypedArray\TypedCollection;

final class IssuingCardholderAuthorizationControlsSpendingLimits extends TypedCollection
{
    protected IssuingCardholderSpendingLimit $type;
}
