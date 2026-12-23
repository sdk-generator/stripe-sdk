<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\EnhancedEligibilityTypes;
use \TypedArray\TypedCollection;

final class DisputeEnhancedEligibilityTypes extends TypedCollection
{
    protected EnhancedEligibilityTypes $type;
}
