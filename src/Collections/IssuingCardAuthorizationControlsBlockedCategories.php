<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BlockedCategories;
use \TypedArray\TypedCollection;

final class IssuingCardAuthorizationControlsBlockedCategories extends TypedCollection
{
    protected BlockedCategories $type;
}
