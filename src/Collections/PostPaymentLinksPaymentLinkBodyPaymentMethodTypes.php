<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentLinkPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostPaymentLinksPaymentLinkBodyPaymentMethodTypes extends TypedMap
{
    protected PaymentLinkPaymentMethodTypesItem $type;
}
