<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsSessionBodyShippingOptionsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsSessionBodyShippingOptions extends TypedCollection
{
    protected PostCheckoutSessionsSessionBodyShippingOptionsItem $type;
}
