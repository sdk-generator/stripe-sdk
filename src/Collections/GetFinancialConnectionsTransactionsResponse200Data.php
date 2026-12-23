<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\FinancialConnectionsTransaction;
use \TypedArray\TypedCollection;

final class GetFinancialConnectionsTransactionsResponse200Data extends TypedCollection
{
    protected FinancialConnectionsTransaction $type;
}
