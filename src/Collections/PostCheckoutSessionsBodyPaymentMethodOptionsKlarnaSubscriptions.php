<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Klarna\Subscriptions\Item;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyPaymentMethodOptionsKlarnaSubscriptions extends TypedCollection
{
    protected Item $type;
}
