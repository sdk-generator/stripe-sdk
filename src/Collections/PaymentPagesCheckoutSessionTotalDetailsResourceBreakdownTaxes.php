<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\LineItemsTaxAmount;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionTotalDetailsResourceBreakdownTaxes extends TypedCollection
{
    protected LineItemsTaxAmount $type;
}
