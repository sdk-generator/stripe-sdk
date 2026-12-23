<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\Klarna\Option1\Subscriptions\Item;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsKlarnaOption1SubscriptionsList extends TypedCollection
{
    protected Item $type;
}
