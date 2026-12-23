<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BalanceTransaction;
use \TypedArray\TypedCollection;

final class GetBalanceTransactionsResponse200Data extends TypedCollection
{
    protected BalanceTransaction $type;
}
