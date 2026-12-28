<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PaymentPagesCheckoutSessionShippingAddressCollection;

use \StripeSDK\Enums\PaymentLinksResourceShippingAddressCollectionAllowedCountries;
use \TypedArray\TypedCollection;

final class AllowedCountries extends TypedCollection
{
    protected PaymentLinksResourceShippingAddressCollectionAllowedCountries $type;
}
