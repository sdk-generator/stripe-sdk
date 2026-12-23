<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AvailablePayoutMethods;
use \TypedArray\TypedCollection;

final class BankAccountAvailablePayoutMethods extends TypedCollection
{
    protected AvailablePayoutMethods $type;
}
