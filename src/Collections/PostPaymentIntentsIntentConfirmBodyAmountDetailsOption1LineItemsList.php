<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\Option1\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentConfirmBodyAmountDetailsOption1LineItemsList extends TypedCollection
{
    protected Item $type;
}
