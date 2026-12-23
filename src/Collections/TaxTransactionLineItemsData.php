<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Tax\TransactionLineItem;
use \TypedArray\TypedCollection;

final class TaxTransactionLineItemsData extends TypedCollection
{
    protected TransactionLineItem $type;
}
