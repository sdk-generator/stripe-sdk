<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoicePayment;
use \TypedArray\TypedCollection;

final class GetInvoicePaymentsResponse200Data extends TypedCollection
{
    protected InvoicePayment $type;
}
