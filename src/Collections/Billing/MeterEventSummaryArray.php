<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

use \StripeSDK\DTOs\Billing\MeterEventSummary;
use \TypedArray\TypedCollection;

final class MeterEventSummaryArray extends TypedCollection
{
    protected MeterEventSummary $type;
}
