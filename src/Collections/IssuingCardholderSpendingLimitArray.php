<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\IssuingCardholderSpendingLimit;
use \TypedArray\TypedCollection;

final class IssuingCardholderSpendingLimitArray extends TypedCollection
{
    protected IssuingCardholderSpendingLimit $type;
}
