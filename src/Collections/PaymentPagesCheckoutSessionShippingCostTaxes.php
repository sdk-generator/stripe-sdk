<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\LineItemsTaxAmount;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionShippingCostTaxes extends TypedCollection
{
    protected LineItemsTaxAmount $type;
}
