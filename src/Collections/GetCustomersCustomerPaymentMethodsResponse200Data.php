<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentMethod;
use \TypedArray\TypedCollection;

final class GetCustomersCustomerPaymentMethodsResponse200Data extends TypedCollection
{
    protected PaymentMethod $type;
}
