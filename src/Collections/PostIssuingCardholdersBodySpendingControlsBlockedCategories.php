<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\Post\SpendingControlsBlockedCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodySpendingControlsBlockedCategories extends TypedMap
{
    protected SpendingControlsBlockedCategories $type;
}
