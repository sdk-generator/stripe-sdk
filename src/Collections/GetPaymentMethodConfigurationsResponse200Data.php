<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentMethodConfiguration;
use \TypedArray\TypedCollection;

final class GetPaymentMethodConfigurationsResponse200Data extends TypedCollection
{
    protected PaymentMethodConfiguration $type;
}
