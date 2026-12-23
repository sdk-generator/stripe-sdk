<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentPagesCheckoutSessionOptionalItem;
use \TypedArray\TypedCollection;

final class CheckoutSessionOptionalItems extends TypedCollection
{
    protected PaymentPagesCheckoutSessionOptionalItem $type;
}
