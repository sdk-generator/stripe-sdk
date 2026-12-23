<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedCardPresences;
use \TypedArray\TypedCollection;

final class IssuingCardholderAuthorizationControlsAllowedCardPresences extends TypedCollection
{
    protected AllowedCardPresences $type;
}
