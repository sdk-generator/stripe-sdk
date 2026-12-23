<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\Post\SpendingControlsAllowedCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardsBodySpendingControlsAllowedCategories extends TypedMap
{
    protected SpendingControlsAllowedCategories $type;
}
