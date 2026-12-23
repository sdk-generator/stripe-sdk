<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentPagesCheckoutSessionDiscount;
use \TypedArray\TypedCollection;

final class CheckoutSessionDiscounts extends TypedCollection
{
    protected PaymentPagesCheckoutSessionDiscount $type;
}
