<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPaymentIntentsBodyAmountDetailsLineItemsItem;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsBodyAmountDetailsLineItems extends TypedCollection
{
    protected PostPaymentIntentsBodyAmountDetailsLineItemsItem $type;
}
