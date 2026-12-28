<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoiceItemThresholdReason;
use \TypedArray\TypedCollection;

final class InvoiceItemThresholdReasonArray extends TypedCollection
{
    protected InvoiceItemThresholdReason $type;
}
