<?php
declare(strict_types=1);

namespace StripeSDK\Collections\FinancialConnections;

use \StripeSDK\DTOs\FinancialConnections\Account;
use \TypedArray\TypedCollection;

final class AccountArray extends TypedCollection
{
    protected Account $type;
}
