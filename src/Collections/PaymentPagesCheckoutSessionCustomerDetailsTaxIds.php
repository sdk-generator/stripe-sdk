<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentPagesCheckoutSessionTaxId;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionCustomerDetailsTaxIds extends TypedCollection
{
    protected PaymentPagesCheckoutSessionTaxId $type;
}
