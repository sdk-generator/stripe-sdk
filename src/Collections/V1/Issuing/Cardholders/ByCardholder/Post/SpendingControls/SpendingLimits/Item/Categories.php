<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls\SpendingLimits\Item;

use \StripeSDK\Enums\IssuingCardSpendingLimitCategories;
use \TypedArray\TypedMap;

final class Categories extends TypedMap
{
    protected IssuingCardSpendingLimitCategories $type;
}
