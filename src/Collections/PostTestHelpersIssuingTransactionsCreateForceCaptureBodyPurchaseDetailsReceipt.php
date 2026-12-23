<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateForceCapture\Post\PurchaseDetails\Receipt\Item;
use \TypedArray\TypedCollection;

final class PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsReceipt extends TypedCollection
{
    protected Item $type;
}
