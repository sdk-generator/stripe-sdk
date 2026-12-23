<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BrandsBlocked;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked extends TypedMap
{
    protected BrandsBlocked $type;
}
