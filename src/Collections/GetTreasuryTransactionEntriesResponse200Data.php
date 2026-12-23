<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryTransactionEntry;
use \TypedArray\TypedCollection;

final class GetTreasuryTransactionEntriesResponse200Data extends TypedCollection
{
    protected TreasuryTransactionEntry $type;
}
