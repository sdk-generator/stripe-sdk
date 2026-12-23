<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControlsBlockedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersCardholderBodySpendingControlsBlockedCardPresences extends TypedMap
{
    protected SpendingControlsBlockedCardPresences $type;
}
