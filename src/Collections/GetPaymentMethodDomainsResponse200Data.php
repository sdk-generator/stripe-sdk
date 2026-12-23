<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentMethodDomain;
use \TypedArray\TypedCollection;

final class GetPaymentMethodDomainsResponse200Data extends TypedCollection
{
    protected PaymentMethodDomain $type;
}
