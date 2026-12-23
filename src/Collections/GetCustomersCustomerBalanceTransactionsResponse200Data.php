<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CustomerBalanceTransaction;
use \TypedArray\TypedCollection;

final class GetCustomersCustomerBalanceTransactionsResponse200Data extends TypedCollection
{
    protected CustomerBalanceTransaction $type;
}
