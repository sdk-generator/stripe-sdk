<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxTransactionLineItem;
use \TypedArray\TypedCollection;

final class GetTaxTransactionsTransactionLineItemsResponse200Data extends TypedCollection
{
    protected TaxTransactionLineItem $type;
}
