<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CountrySpec;
use \TypedArray\TypedCollection;

final class GetCountrySpecsResponse200Data extends TypedCollection
{
    protected CountrySpec $type;
}
