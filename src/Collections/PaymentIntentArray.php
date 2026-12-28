<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentIntent;
use \TypedArray\TypedCollection;

final class PaymentIntentArray extends TypedCollection
{
    protected PaymentIntent $type;
}
