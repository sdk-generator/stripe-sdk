<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentMethodConfiguration;
use \TypedArray\TypedCollection;

final class PaymentMethodConfigurationArray extends TypedCollection
{
    protected PaymentMethodConfiguration $type;
}
