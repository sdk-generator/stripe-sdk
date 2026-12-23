<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingTransaction;
use \TypedArray\TypedCollection;

final class IssuingAuthorizationTransactions extends TypedCollection
{
    protected IssuingTransaction $type;
}
