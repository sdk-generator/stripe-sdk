<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BlockedCardPresences;
use \TypedArray\TypedCollection;

final class IssuingCardAuthorizationControlsBlockedCardPresences extends TypedCollection
{
    protected BlockedCardPresences $type;
}
