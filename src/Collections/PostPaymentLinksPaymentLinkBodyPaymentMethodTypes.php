<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentLinksPaymentLinkBodyPaymentMethodTypes extends TypedMap
{
    protected PaymentMethodTypes $type;
}
