<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\Post\ShippingAddressCollectionAllowedCountries;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyShippingAddressCollectionAllowedCountries extends TypedMap
{
    protected ShippingAddressCollectionAllowedCountries $type;
}
