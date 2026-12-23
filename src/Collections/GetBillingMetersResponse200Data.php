<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingMeter;
use \TypedArray\TypedCollection;

final class GetBillingMetersResponse200Data extends TypedCollection
{
    protected BillingMeter $type;
}
