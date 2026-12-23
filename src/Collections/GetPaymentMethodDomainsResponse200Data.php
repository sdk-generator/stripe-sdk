<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentMethodDomain;
use \TypedArray\TypedCollection;

final class GetPaymentMethodDomainsResponse200Data extends TypedCollection
{
    protected PaymentMethodDomain $type;
}
