<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ClimateSupplier;
use \TypedArray\TypedCollection;

final class GetClimateSuppliersResponse200Data extends TypedCollection
{
    protected ClimateSupplier $type;
}
