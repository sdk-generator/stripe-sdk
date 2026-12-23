<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsAllowedCategoriesItem;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersCardholderBodySpendingControlsAllowedCategories extends TypedMap
{
    protected IssuingCardAuthorizationControlsAllowedCategoriesItem $type;
}
