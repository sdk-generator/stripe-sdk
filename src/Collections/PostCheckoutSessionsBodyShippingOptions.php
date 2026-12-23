<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsBodyShippingOptionsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyShippingOptions extends TypedCollection
{
    protected PostCheckoutSessionsBodyShippingOptionsItem $type;
}
