<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsAllowedCardPresences;
use \TypedArray\TypedMap;

final class AllowedCardPresences extends TypedMap
{
    protected IssuingCardAuthorizationControlsAllowedCardPresences $type;
}
