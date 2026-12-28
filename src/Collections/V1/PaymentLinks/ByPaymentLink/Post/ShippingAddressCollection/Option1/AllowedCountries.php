<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post\ShippingAddressCollection\Option1;

use \StripeSDK\Enums\PaymentLinksResourceShippingAddressCollectionAllowedCountries;
use \TypedArray\TypedCollection;

final class AllowedCountries extends TypedCollection
{
    protected PaymentLinksResourceShippingAddressCollectionAllowedCountries $type;
}
