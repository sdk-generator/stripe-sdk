<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls;

use \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls\SpendingLimits\Item;
use \TypedArray\TypedCollection;

final class SpendingLimits extends TypedCollection
{
    protected Item $type;
}
