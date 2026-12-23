<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPaymentLinksBodyLineItemsItem;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyLineItems extends TypedCollection
{
    protected PostPaymentLinksBodyLineItemsItem $type;
}
