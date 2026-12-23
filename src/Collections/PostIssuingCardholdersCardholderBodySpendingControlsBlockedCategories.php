<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BlockedCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersCardholderBodySpendingControlsBlockedCategories extends TypedMap
{
    protected BlockedCategories $type;
}
