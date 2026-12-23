<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card\RestrictionsBrandsBlocked;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked extends TypedMap
{
    protected RestrictionsBrandsBlocked $type;
}
