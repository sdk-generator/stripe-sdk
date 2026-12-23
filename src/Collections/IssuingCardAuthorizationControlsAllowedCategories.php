<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedCategories;
use \TypedArray\TypedCollection;

final class IssuingCardAuthorizationControlsAllowedCategories extends TypedCollection
{
    protected AllowedCategories $type;
}
