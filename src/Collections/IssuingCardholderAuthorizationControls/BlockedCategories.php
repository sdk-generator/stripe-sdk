<?php
declare(strict_types=1);

namespace StripeSDK\Collections\IssuingCardholderAuthorizationControls;

use \StripeSDK\Enums\IssuingCardAuthorizationControlsBlockedCategories;
use \TypedArray\TypedCollection;

final class BlockedCategories extends TypedCollection
{
    protected IssuingCardAuthorizationControlsBlockedCategories $type;
}
