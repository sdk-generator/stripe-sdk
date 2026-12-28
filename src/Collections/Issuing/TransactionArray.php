<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

use \StripeSDK\DTOs\Issuing\Transaction;
use \TypedArray\TypedCollection;

final class TransactionArray extends TypedCollection
{
    protected Transaction $type;
}
