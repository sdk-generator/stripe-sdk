<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post\PaymentMethodOptions\Klarna;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Klarna\Subscriptions\Item;
use \TypedArray\TypedCollection;

final class Subscriptions extends TypedCollection
{
    protected Item $type;
}
