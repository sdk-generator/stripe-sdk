<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControlsBlockedCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersCardholderBodySpendingControlsBlockedCategories extends TypedMap
{
    protected SpendingControlsBlockedCategories $type;
}
