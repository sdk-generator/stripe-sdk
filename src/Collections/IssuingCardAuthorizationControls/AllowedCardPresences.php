<?php
declare(strict_types=1);

namespace StripeSDK\Collections\IssuingCardAuthorizationControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsAllowedCardPresences;
use \TypedArray\TypedCollection;

final class AllowedCardPresences extends TypedCollection
{
    protected IssuingCardAuthorizationControlsAllowedCardPresences $type;
}
