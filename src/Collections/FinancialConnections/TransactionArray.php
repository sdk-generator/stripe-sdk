<?php
declare(strict_types=1);

namespace StripeSDK\Collections\FinancialConnections;

use \StripeSDK\DTOs\FinancialConnections\Transaction;
use \TypedArray\TypedCollection;

final class TransactionArray extends TypedCollection
{
    protected Transaction $type;
}
