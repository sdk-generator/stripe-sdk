<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cards\ByCard\Post\SpendingControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsBlockedCardPresences;
use \TypedArray\TypedMap;

final class BlockedCardPresences extends TypedMap
{
    protected IssuingCardAuthorizationControlsBlockedCardPresences $type;
}
