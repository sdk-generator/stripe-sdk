<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ShippingRate;
use \TypedArray\TypedCollection;

final class GetShippingRatesResponse200Data extends TypedCollection
{
    protected ShippingRate $type;
}
