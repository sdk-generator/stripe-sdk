<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\Transaction;
use \TypedArray\TypedCollection;

final class GetTreasuryTransactionsResponse200Data extends TypedCollection
{
    protected Transaction $type;
}
