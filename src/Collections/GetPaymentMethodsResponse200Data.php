<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentMethod;
use \TypedArray\TypedCollection;

final class GetPaymentMethodsResponse200Data extends TypedCollection
{
    protected PaymentMethod $type;
}
