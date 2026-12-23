<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\FinancialConnections\Transaction;
use \TypedArray\TypedCollection;

final class GetFinancialConnectionsTransactionsResponse200Data extends TypedCollection
{
    protected Transaction $type;
}
