<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryFinancialAccountsResourceFinancialAddress;
use \TypedArray\TypedCollection;

final class TreasuryFinancialAccountFinancialAddresses extends TypedCollection
{
    protected TreasuryFinancialAccountsResourceFinancialAddress $type;
}
