<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Billing\MeterEventSummary;
use \TypedArray\TypedCollection;

final class GetBillingMetersIdEventSummariesResponse200Data extends TypedCollection
{
    protected MeterEventSummary $type;
}
