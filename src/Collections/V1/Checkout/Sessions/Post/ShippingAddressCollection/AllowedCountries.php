<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post\ShippingAddressCollection;

use \StripeSDK\Enums\PaymentLinksResourceShippingAddressCollectionAllowedCountries;
use \TypedArray\TypedMap;

final class AllowedCountries extends TypedMap
{
    protected PaymentLinksResourceShippingAddressCollectionAllowedCountries $type;
}
