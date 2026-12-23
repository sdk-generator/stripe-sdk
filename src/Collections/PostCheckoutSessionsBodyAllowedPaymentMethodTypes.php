<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostCheckoutSessionsBodyAllowedPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PostCheckoutSessionsBodyAllowedPaymentMethodTypesItem $type;
}
