<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Terminal;

use \StripeSDK\DTOs\Terminal\Location;
use \TypedArray\TypedCollection;

final class LocationArray extends TypedCollection
{
    protected Location $type;
}
