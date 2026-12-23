<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ThresholdsResourceUsageAlertFilter;
use \TypedArray\TypedCollection;

final class ThresholdsResourceUsageThresholdConfigFilters extends TypedCollection
{
    protected ThresholdsResourceUsageAlertFilter $type;
}
