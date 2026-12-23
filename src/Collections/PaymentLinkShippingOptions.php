<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentLinksResourceShippingOption;
use \TypedArray\TypedCollection;

final class PaymentLinkShippingOptions extends TypedCollection
{
    protected PaymentLinksResourceShippingOption $type;
}
