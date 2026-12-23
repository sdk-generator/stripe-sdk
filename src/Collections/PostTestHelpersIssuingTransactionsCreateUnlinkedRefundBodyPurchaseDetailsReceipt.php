<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\PurchaseDetails\Receipt\Item;
use \TypedArray\TypedCollection;

final class PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsReceipt extends TypedCollection
{
    protected Item $type;
}
