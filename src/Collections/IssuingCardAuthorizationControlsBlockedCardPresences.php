<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CardPresence;
use \TypedArray\TypedCollection;

final class IssuingCardAuthorizationControlsBlockedCardPresences extends TypedCollection
{
    protected CardPresence $type;
}
