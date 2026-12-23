<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Issuing\Transaction;
use \TypedArray\TypedCollection;

final class IssuingAuthorizationTransactions extends TypedCollection
{
    protected Transaction $type;
}
