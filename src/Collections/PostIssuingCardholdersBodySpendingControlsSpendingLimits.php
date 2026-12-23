<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Issuing\Cardholders\Post\SpendingControls\SpendingLimits\Item;
use \TypedArray\TypedCollection;

final class PostIssuingCardholdersBodySpendingControlsSpendingLimits extends TypedCollection
{
    protected Item $type;
}
