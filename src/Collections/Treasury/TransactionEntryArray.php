<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\TransactionEntry;
use \TypedArray\TypedCollection;

final class TransactionEntryArray extends TypedCollection
{
    protected TransactionEntry $type;
}
