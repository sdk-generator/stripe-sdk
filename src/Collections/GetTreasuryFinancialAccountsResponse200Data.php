<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryFinancialAccount;
use \TypedArray\TypedCollection;

final class GetTreasuryFinancialAccountsResponse200Data extends TypedCollection
{
    protected TreasuryFinancialAccount $type;
}
