<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls\SpendingLimits\Item;
use \TypedArray\TypedCollection;

final class PostIssuingCardholdersCardholderBodySpendingControlsSpendingLimits extends TypedCollection
{
    protected Item $type;
}
