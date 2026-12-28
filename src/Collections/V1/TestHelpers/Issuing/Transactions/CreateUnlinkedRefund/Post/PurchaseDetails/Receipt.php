<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\PurchaseDetails;

use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\PurchaseDetails\Receipt\Item;
use \TypedArray\TypedCollection;

final class Receipt extends TypedCollection
{
    protected Item $type;
}
