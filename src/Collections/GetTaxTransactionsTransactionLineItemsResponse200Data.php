<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Tax\TransactionLineItem;
use \TypedArray\TypedCollection;

final class GetTaxTransactionsTransactionLineItemsResponse200Data extends TypedCollection
{
    protected TransactionLineItem $type;
}
