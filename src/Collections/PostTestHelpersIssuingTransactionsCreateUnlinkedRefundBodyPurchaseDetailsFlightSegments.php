<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\PurchaseDetails\Flight\Segments\Item;
use \TypedArray\TypedCollection;

final class PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsFlightSegments extends TypedCollection
{
    protected Item $type;
}
