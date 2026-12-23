<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CardPresence;
use \TypedArray\TypedMap;

final class PostIssuingCardsBodySpendingControlsBlockedCardPresences extends TypedMap
{
    protected CardPresence $type;
}
