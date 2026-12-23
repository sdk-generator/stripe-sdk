<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card\RestrictionsFundingTypesBlocked;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsFundingTypesBlocked extends TypedMap
{
    protected RestrictionsFundingTypesBlocked $type;
}
