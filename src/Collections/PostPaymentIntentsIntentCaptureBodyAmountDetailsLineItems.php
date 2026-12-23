<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\AmountDetails\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItems extends TypedCollection
{
    protected Item $type;
}
