<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\IssuingCardSpendingLimitCategories as IssuingCardSpendingLimitCategories2;
use \TypedArray\TypedCollection;

final class IssuingCardSpendingLimitCategories extends TypedCollection
{
    protected IssuingCardSpendingLimitCategories2 $type;
}
