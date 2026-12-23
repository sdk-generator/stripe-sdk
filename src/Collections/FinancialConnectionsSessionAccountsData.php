<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\FinancialConnections\Account;
use \TypedArray\TypedCollection;

final class FinancialConnectionsSessionAccountsData extends TypedCollection
{
    protected Account $type;
}
