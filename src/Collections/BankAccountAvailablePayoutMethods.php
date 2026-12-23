<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Method;
use \TypedArray\TypedCollection;

final class BankAccountAvailablePayoutMethods extends TypedCollection
{
    protected Method $type;
}
