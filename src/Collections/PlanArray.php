<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Plan;
use \TypedArray\TypedCollection;

final class PlanArray extends TypedCollection
{
    protected Plan $type;
}
