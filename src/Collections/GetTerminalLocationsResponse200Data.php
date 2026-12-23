<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Terminal\Location;
use \TypedArray\TypedCollection;

final class GetTerminalLocationsResponse200Data extends TypedCollection
{
    protected Location $type;
}
