<?php
declare(strict_types=1);

namespace StripeSDK\Collections\TreasuryFinancialAccountsResourceClosedStatusDetails;

use \StripeSDK\Enums\TreasuryFinancialAccountsResourceClosedStatusDetailsReasons;
use \TypedArray\TypedCollection;

final class Reasons extends TypedCollection
{
    protected TreasuryFinancialAccountsResourceClosedStatusDetailsReasons $type;
}
