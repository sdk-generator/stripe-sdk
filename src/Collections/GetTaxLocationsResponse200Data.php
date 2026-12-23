<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Tax\Location;
use \TypedArray\TypedCollection;

final class GetTaxLocationsResponse200Data extends TypedCollection
{
    protected Location $type;
}
