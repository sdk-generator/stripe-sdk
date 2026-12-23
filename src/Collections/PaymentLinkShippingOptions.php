<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentLinksResourceShippingOption;
use \TypedArray\TypedCollection;

final class PaymentLinkShippingOptions extends TypedCollection
{
    protected PaymentLinksResourceShippingOption $type;
}
