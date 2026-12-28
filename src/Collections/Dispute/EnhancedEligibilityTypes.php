<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Dispute;

use \StripeSDK\Enums\DisputeEnhancedEligibilityTypes;
use \TypedArray\TypedCollection;

final class EnhancedEligibilityTypes extends TypedCollection
{
    protected DisputeEnhancedEligibilityTypes $type;
}
