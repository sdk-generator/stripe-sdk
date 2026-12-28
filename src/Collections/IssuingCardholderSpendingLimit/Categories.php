<?php
declare(strict_types=1);

namespace StripeSDK\Collections\IssuingCardholderSpendingLimit;

use \StripeSDK\Enums\IssuingCardSpendingLimitCategories;
use \TypedArray\TypedCollection;

final class Categories extends TypedCollection
{
    protected IssuingCardSpendingLimitCategories $type;
}
