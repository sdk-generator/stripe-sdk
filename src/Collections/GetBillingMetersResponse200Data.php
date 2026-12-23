<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Billing\Meter;
use \TypedArray\TypedCollection;

final class GetBillingMetersResponse200Data extends TypedCollection
{
    protected Meter $type;
}
