<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BlockedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardsBodySpendingControlsBlockedCardPresences extends TypedMap
{
    protected BlockedCardPresences $type;
}
