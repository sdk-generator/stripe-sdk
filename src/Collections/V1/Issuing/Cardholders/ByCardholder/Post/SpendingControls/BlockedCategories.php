<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsBlockedCategories;
use \TypedArray\TypedMap;

final class BlockedCategories extends TypedMap
{
    protected IssuingCardAuthorizationControlsBlockedCategories $type;
}
