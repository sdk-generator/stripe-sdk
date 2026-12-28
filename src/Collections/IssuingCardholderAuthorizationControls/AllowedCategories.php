<?php
declare(strict_types=1);

namespace StripeSDK\Collections\IssuingCardholderAuthorizationControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsAllowedCategories;
use \TypedArray\TypedCollection;

final class AllowedCategories extends TypedCollection
{
    protected IssuingCardAuthorizationControlsAllowedCategories $type;
}
