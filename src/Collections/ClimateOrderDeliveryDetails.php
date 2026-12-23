<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ClimateRemovalsOrderDeliveries;
use \TypedArray\TypedCollection;

final class ClimateOrderDeliveryDetails extends TypedCollection
{
    protected ClimateRemovalsOrderDeliveries $type;
}
