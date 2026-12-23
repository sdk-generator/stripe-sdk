<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\IssuingTransactionReceiptData;
use \TypedArray\TypedCollection;

final class IssuingTransactionPurchaseDetailsReceipt extends TypedCollection
{
    protected IssuingTransactionReceiptData $type;
}
