<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentPagesCheckoutSessionShippingOption;
use \TypedArray\TypedCollection;

final class CheckoutSessionShippingOptions extends TypedCollection
{
    protected PaymentPagesCheckoutSessionShippingOption $type;
}
