<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\InvoicePayment;
use \TypedArray\TypedCollection;

final class InvoicePaymentsData extends TypedCollection
{
    protected InvoicePayment $type;
}
