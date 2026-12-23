<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\ByCard\Post\SpendingControlsBlockedCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardsCardBodySpendingControlsBlockedCategories extends TypedMap
{
    protected SpendingControlsBlockedCategories $type;
}
