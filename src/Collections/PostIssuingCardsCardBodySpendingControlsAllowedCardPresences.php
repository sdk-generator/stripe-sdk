<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\ByCard\Post\SpendingControlsAllowedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardsCardBodySpendingControlsAllowedCardPresences extends TypedMap
{
    protected SpendingControlsAllowedCardPresences $type;
}
