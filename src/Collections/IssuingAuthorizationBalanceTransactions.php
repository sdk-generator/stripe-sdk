<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\BalanceTransaction;
use \TypedArray\TypedCollection;

final class IssuingAuthorizationBalanceTransactions extends TypedCollection
{
    protected BalanceTransaction $type;
}
