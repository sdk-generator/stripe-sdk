<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateForceCapture\Post\PurchaseDetails\Flight\Segments\Item;
use \TypedArray\TypedCollection;

final class PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFlightSegments extends TypedCollection
{
    protected Item $type;
}
