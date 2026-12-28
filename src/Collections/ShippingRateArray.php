<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ShippingRate;
use \TypedArray\TypedCollection;

final class ShippingRateArray extends TypedCollection
{
    protected ShippingRate $type;
}
