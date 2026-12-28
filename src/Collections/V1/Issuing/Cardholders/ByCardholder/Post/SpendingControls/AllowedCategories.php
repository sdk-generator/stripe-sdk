<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsAllowedCategories;
use \TypedArray\TypedMap;

final class AllowedCategories extends TypedMap
{
    protected IssuingCardAuthorizationControlsAllowedCategories $type;
}
