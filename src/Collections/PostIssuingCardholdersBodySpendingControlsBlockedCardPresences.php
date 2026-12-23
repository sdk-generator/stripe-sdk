<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\Post\SpendingControlsBlockedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodySpendingControlsBlockedCardPresences extends TypedMap
{
    protected SpendingControlsBlockedCardPresences $type;
}
