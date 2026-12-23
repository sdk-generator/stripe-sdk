<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\LineItemsDiscountAmount;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionTotalDetailsResourceBreakdownDiscounts extends TypedCollection
{
    protected LineItemsDiscountAmount $type;
}
