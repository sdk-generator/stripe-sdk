<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\ByCard\Post\SpendingControlsBlockedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardsCardBodySpendingControlsBlockedCardPresences extends TypedMap
{
    protected SpendingControlsBlockedCardPresences $type;
}
