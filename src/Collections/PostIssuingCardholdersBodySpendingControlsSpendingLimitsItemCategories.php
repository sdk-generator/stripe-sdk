<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\Post\SpendingControls\SpendingLimits\ItemCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodySpendingControlsSpendingLimitsItemCategories extends TypedMap
{
    protected ItemCategories $type;
}
