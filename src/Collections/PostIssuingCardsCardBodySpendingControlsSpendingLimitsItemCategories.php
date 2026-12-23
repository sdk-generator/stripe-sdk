<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\ByCard\Post\SpendingControls\SpendingLimits\ItemCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardsCardBodySpendingControlsSpendingLimitsItemCategories extends TypedMap
{
    protected ItemCategories $type;
}
