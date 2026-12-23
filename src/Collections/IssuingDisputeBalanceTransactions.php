<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BalanceTransaction;
use \TypedArray\TypedCollection;

final class IssuingDisputeBalanceTransactions extends TypedCollection
{
    protected BalanceTransaction $type;
}
