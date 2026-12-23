<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentLinks\Post\PaymentMethodOptions\Card\RestrictionsBrandsBlocked;
use \TypedArray\TypedMap;

final class PostPaymentLinksBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked extends TypedMap
{
    protected RestrictionsBrandsBlocked $type;
}
