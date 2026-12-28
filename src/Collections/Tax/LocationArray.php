<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Tax;

use \StripeSDK\DTOs\Tax\Location;
use \TypedArray\TypedCollection;

final class LocationArray extends TypedCollection
{
    protected Location $type;
}
