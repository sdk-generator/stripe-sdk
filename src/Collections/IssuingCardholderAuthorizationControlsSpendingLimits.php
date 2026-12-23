<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingCardholderSpendingLimit;
use \TypedArray\TypedCollection;

final class IssuingCardholderAuthorizationControlsSpendingLimits extends TypedCollection
{
    protected IssuingCardholderSpendingLimit $type;
}
