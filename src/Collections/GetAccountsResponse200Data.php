<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Account;
use \TypedArray\TypedCollection;

final class GetAccountsResponse200Data extends TypedCollection
{
    protected Account $type;
}
