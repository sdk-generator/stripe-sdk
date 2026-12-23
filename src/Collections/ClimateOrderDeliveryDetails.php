<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ClimateRemovalsOrderDeliveries;
use \TypedArray\TypedCollection;

final class ClimateOrderDeliveryDetails extends TypedCollection
{
    protected ClimateRemovalsOrderDeliveries $type;
}
