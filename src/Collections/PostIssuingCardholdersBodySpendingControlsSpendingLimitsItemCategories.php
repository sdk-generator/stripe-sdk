<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Categories;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodySpendingControlsSpendingLimitsItemCategories extends TypedMap
{
    protected Categories $type;
}
