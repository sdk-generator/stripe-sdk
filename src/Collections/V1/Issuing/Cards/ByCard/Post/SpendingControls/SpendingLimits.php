<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cards\ByCard\Post\SpendingControls;

use \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\SpendingControls\SpendingLimits\Item;
use \TypedArray\TypedCollection;

final class SpendingLimits extends TypedCollection
{
    protected Item $type;
}
