<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1;

use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1\Subscriptions\Item;
use \TypedArray\TypedCollection;

final class Subscriptions extends TypedCollection
{
    protected Item $type;
}
