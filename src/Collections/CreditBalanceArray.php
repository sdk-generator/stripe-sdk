<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CreditBalance;
use \TypedArray\TypedCollection;

final class CreditBalanceArray extends TypedCollection
{
    protected CreditBalance $type;
}
