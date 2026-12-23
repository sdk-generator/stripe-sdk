<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\SpendingControls\SpendingLimits\Item;
use \TypedArray\TypedCollection;

final class PostIssuingCardsCardBodySpendingControlsSpendingLimits extends TypedCollection
{
    protected Item $type;
}
