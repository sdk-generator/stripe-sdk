<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\Post\SpendingControlsAllowedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodySpendingControlsAllowedCardPresences extends TypedMap
{
    protected SpendingControlsAllowedCardPresences $type;
}
