<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedCountries;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionShippingAddressCollectionAllowedCountries extends TypedCollection
{
    protected AllowedCountries $type;
}
