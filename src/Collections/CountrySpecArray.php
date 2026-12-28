<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CountrySpec;
use \TypedArray\TypedCollection;

final class CountrySpecArray extends TypedCollection
{
    protected CountrySpec $type;
}
