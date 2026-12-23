<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentIntents\Post\AmountDetails\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsBodyAmountDetailsLineItems extends TypedCollection
{
    protected Item $type;
}
