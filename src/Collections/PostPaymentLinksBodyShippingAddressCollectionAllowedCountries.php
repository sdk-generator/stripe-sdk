<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentLinks\Post\ShippingAddressCollectionAllowedCountries;
use \TypedArray\TypedMap;

final class PostPaymentLinksBodyShippingAddressCollectionAllowedCountries extends TypedMap
{
    protected ShippingAddressCollectionAllowedCountries $type;
}
