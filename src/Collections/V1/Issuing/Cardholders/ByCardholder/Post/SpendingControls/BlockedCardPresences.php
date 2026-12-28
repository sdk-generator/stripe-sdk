<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsBlockedCardPresences;
use \TypedArray\TypedMap;

final class BlockedCardPresences extends TypedMap
{
    protected IssuingCardAuthorizationControlsBlockedCardPresences $type;
}
