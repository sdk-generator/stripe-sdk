<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Categories;
use \TypedArray\TypedCollection;

final class IssuingCardholderSpendingLimitCategories extends TypedCollection
{
    protected Categories $type;
}
