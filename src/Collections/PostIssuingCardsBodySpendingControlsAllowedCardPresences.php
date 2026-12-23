<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cards\Post\SpendingControlsAllowedCardPresences;
use \TypedArray\TypedMap;

final class PostIssuingCardsBodySpendingControlsAllowedCardPresences extends TypedMap
{
    protected SpendingControlsAllowedCardPresences $type;
}
