<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPaymentLinksPaymentLinkBodyLineItemsItem;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyLineItems extends TypedCollection
{
    protected PostPaymentLinksPaymentLinkBodyLineItemsItem $type;
}
