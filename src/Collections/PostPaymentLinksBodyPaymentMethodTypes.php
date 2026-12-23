<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentLinks\PostPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentLinksBodyPaymentMethodTypes extends TypedMap
{
    protected PostPaymentMethodTypes $type;
}
