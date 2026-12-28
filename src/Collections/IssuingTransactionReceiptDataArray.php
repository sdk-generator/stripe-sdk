<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\IssuingTransactionReceiptData;
use \TypedArray\TypedCollection;

final class IssuingTransactionReceiptDataArray extends TypedCollection
{
    protected IssuingTransactionReceiptData $type;
}
