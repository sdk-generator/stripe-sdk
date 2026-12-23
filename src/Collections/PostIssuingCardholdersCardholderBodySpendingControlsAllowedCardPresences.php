<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersCardholderBodySpendingControlsAllowedCardPresences extends TypedMap
{
    protected AllowedCardPresences $type;
}
