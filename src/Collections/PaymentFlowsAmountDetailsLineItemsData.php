<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentIntentAmountDetailsLineItem;
use \TypedArray\TypedCollection;

final class PaymentFlowsAmountDetailsLineItemsData extends TypedCollection
{
    protected PaymentIntentAmountDetailsLineItem $type;
}
