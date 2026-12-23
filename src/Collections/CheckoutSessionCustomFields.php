<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentPagesCheckoutSessionCustomFields;
use \TypedArray\TypedCollection;

final class CheckoutSessionCustomFields extends TypedCollection
{
    protected PaymentPagesCheckoutSessionCustomFields $type;
}
