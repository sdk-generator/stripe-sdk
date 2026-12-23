<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentIntent;
use \TypedArray\TypedCollection;

final class GetPaymentIntentsResponse200Data extends TypedCollection
{
    protected PaymentIntent $type;
}
