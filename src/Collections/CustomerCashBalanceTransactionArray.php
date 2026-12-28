<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CustomerCashBalanceTransaction;
use \TypedArray\TypedCollection;

final class CustomerCashBalanceTransactionArray extends TypedCollection
{
    protected CustomerCashBalanceTransaction $type;
}
