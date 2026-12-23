<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPaymentLinksBodyOptionalItemsItem;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyOptionalItems extends TypedCollection
{
    protected PostPaymentLinksBodyOptionalItemsItem $type;
}
