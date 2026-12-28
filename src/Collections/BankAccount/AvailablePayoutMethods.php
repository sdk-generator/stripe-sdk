<?php
declare(strict_types=1);

namespace StripeSDK\Collections\BankAccount;

use \StripeSDK\Enums\BankAccountAvailablePayoutMethods;
use \TypedArray\TypedCollection;

final class AvailablePayoutMethods extends TypedCollection
{
    protected BankAccountAvailablePayoutMethods $type;
}
