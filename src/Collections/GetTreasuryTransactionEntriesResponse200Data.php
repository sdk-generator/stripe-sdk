<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\TransactionEntry;
use \TypedArray\TypedCollection;

final class GetTreasuryTransactionEntriesResponse200Data extends TypedCollection
{
    protected TransactionEntry $type;
}
