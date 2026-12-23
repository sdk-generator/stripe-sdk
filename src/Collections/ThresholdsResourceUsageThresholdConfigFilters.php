<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ThresholdsResourceUsageAlertFilter;
use \TypedArray\TypedCollection;

final class ThresholdsResourceUsageThresholdConfigFilters extends TypedCollection
{
    protected ThresholdsResourceUsageAlertFilter $type;
}
