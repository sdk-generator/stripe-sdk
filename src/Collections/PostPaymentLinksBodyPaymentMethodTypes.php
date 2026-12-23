<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodTypes2;
use \TypedArray\TypedMap;

final class PostPaymentLinksBodyPaymentMethodTypes extends TypedMap
{
    protected PaymentMethodTypes2 $type;
}
