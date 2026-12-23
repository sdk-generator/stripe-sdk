<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BankAccountAvailablePayoutMethods as BankAccountAvailablePayoutMethods2;
use \TypedArray\TypedCollection;

final class BankAccountAvailablePayoutMethods extends TypedCollection
{
    protected BankAccountAvailablePayoutMethods2 $type;
}
