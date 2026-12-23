<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryTransaction;
use \TypedArray\TypedCollection;

final class GetTreasuryTransactionsResponse200Data extends TypedCollection
{
    protected TreasuryTransaction $type;
}
