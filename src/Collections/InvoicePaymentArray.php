<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoicePayment;
use \TypedArray\TypedCollection;

final class InvoicePaymentArray extends TypedCollection
{
    protected InvoicePayment $type;
}
