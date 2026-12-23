<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\ByCard\Post\SpendingControlsAllowedCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardsCardBodySpendingControlsAllowedCategories extends TypedMap
{
    protected SpendingControlsAllowedCategories $type;
}
