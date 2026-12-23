<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsAllowedCategoriesItem;
use \TypedArray\TypedCollection;

final class IssuingCardholderAuthorizationControlsAllowedCategories extends TypedCollection
{
    protected IssuingCardAuthorizationControlsAllowedCategoriesItem $type;
}
