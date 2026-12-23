<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\FinancialAccount;
use \TypedArray\TypedCollection;

final class GetTreasuryFinancialAccountsResponse200Data extends TypedCollection
{
    protected FinancialAccount $type;
}
