<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentIntent;
use \TypedArray\TypedCollection;

final class GetPaymentIntentsSearchResponse200Data extends TypedCollection
{
    protected PaymentIntent $type;
}
