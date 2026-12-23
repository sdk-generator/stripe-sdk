<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\Post\SpendingControlsAllowedCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodySpendingControlsAllowedCategories extends TypedMap
{
    protected SpendingControlsAllowedCategories $type;
}
