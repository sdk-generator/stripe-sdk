<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItem;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItems extends TypedCollection
{
    protected PostPaymentIntentsIntentCaptureBodyAmountDetailsLineItemsItem $type;
}
