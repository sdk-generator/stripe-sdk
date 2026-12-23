<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedCountries;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyShippingAddressCollectionAllowedCountries extends TypedMap
{
    protected AllowedCountries $type;
}
