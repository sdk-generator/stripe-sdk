<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Account;
use \TypedArray\TypedCollection;

final class AccountArray extends TypedCollection
{
    protected Account $type;
}
