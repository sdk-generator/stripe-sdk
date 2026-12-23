<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingMeterEventSummary;
use \TypedArray\TypedCollection;

final class GetBillingMetersIdEventSummariesResponse200Data extends TypedCollection
{
    protected BillingMeterEventSummary $type;
}
