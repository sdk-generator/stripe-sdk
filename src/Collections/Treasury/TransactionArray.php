<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\Transaction;
use \TypedArray\TypedCollection;

final class TransactionArray extends TypedCollection
{
    protected Transaction $type;
}
