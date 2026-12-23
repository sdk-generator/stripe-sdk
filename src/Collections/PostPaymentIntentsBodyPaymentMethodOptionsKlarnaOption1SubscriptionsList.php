<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\Klarna\Option1\Subscriptions\Item;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsBodyPaymentMethodOptionsKlarnaOption1SubscriptionsList extends TypedCollection
{
    protected Item $type;
}
