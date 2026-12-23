<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPaymentLinksBodyShippingOptionsItem;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyShippingOptions extends TypedCollection
{
    protected PostPaymentLinksBodyShippingOptionsItem $type;
}
