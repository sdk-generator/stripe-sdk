<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostPaymentLinksPaymentLinkBodyPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostPaymentLinksPaymentLinkBodyPaymentMethodTypes extends TypedMap
{
    protected PostPaymentLinksPaymentLinkBodyPaymentMethodTypesItem $type;
}
