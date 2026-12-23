<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\Post\SpendingControlsBlockedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardsBodySpendingControlsBlockedCardPresences extends TypedMap
{
    protected SpendingControlsBlockedCardPresences $type;
}
