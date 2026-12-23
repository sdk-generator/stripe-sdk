<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControlsAllowedCategories;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersCardholderBodySpendingControlsAllowedCategories extends TypedMap
{
    protected SpendingControlsAllowedCategories $type;
}
