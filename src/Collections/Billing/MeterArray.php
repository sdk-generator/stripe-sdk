<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

use \StripeSDK\DTOs\Billing\Meter;
use \TypedArray\TypedCollection;

final class MeterArray extends TypedCollection
{
    protected Meter $type;
}
