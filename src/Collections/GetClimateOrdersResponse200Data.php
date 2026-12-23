<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Climate\Order;
use \TypedArray\TypedCollection;

final class GetClimateOrdersResponse200Data extends TypedCollection
{
    protected Order $type;
}
