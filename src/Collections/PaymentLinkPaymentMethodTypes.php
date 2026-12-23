<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentLinkPaymentMethodTypes as PaymentLinkPaymentMethodTypes2;
use \TypedArray\TypedCollection;

final class PaymentLinkPaymentMethodTypes extends TypedCollection
{
    protected PaymentLinkPaymentMethodTypes2 $type;
}
