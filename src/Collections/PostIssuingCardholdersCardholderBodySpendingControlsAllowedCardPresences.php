<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControlsAllowedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersCardholderBodySpendingControlsAllowedCardPresences extends TypedMap
{
    protected SpendingControlsAllowedCardPresences $type;
}
