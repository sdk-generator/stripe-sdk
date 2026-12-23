<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CustomerCashBalanceTransaction;
use \TypedArray\TypedCollection;

final class GetCustomersCustomerCashBalanceTransactionsResponse200Data extends TypedCollection
{
    protected CustomerCashBalanceTransaction $type;
}
