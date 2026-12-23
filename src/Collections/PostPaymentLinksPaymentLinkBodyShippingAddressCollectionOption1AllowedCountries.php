<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\ShippingAddressCollection\Option1AllowedCountries;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyShippingAddressCollectionOption1AllowedCountries extends TypedCollection
{
    protected Option1AllowedCountries $type;
}
