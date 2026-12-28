<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\BankAccount;
use \TypedArray\TypedCollection;

final class BankAccountArray extends TypedCollection
{
    protected BankAccount $type;
}
