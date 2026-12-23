<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentLinksResourceShippingAddressCollectionAllowedCountriesItem;
use \TypedArray\TypedCollection;

final class PaymentLinksResourceShippingAddressCollectionAllowedCountries extends TypedCollection
{
    protected PaymentLinksResourceShippingAddressCollectionAllowedCountriesItem $type;
}
