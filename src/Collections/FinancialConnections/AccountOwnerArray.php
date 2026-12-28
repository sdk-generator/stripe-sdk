<?php
declare(strict_types=1);

namespace StripeSDK\Collections\FinancialConnections;

use \StripeSDK\DTOs\FinancialConnections\AccountOwner;
use \TypedArray\TypedCollection;

final class AccountOwnerArray extends TypedCollection
{
    protected AccountOwner $type;
}
