<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentMethodDetailsCardInstallmentsPlan;
use \TypedArray\TypedCollection;

final class PaymentMethodOptionsCardInstallmentsAvailablePlans extends TypedCollection
{
    protected PaymentMethodDetailsCardInstallmentsPlan $type;
}
