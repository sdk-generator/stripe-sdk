<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsBodyDiscountsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyDiscounts extends TypedCollection
{
    protected PostCheckoutSessionsBodyDiscountsItem $type;
}
