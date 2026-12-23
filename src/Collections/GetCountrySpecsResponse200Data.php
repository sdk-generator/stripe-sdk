<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CountrySpec;
use \TypedArray\TypedCollection;

final class GetCountrySpecsResponse200Data extends TypedCollection
{
    protected CountrySpec $type;
}
