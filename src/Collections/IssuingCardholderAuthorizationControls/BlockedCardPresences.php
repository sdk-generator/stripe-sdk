<?php
declare(strict_types=1);

namespace StripeSDK\Collections\IssuingCardholderAuthorizationControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsBlockedCardPresences;
use \TypedArray\TypedCollection;

final class BlockedCardPresences extends TypedCollection
{
    protected IssuingCardAuthorizationControlsBlockedCardPresences $type;
}
