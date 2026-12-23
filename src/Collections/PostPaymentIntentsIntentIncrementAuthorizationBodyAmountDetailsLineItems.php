<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetailsLineItems extends TypedCollection
{
    protected Item $type;
}
