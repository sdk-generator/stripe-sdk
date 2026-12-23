<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodTypes2;
use \TypedArray\TypedCollection;

final class PaymentLinkPaymentMethodTypes extends TypedCollection
{
    protected PaymentMethodTypes2 $type;
}
