<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoiceItemThresholdReason;
use \TypedArray\TypedCollection;

final class InvoiceThresholdReasonItemReasons extends TypedCollection
{
    protected InvoiceItemThresholdReason $type;
}
