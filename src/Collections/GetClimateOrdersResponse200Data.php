<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ClimateOrder;
use \TypedArray\TypedCollection;

final class GetClimateOrdersResponse200Data extends TypedCollection
{
    protected ClimateOrder $type;
}
