<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\Post\SpendingControls\SpendingLimits\ItemCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardsBodySpendingControlsSpendingLimitsItemCategories extends TypedMap
{
    protected ItemCategories $type;
}
