<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceClosedStatusDetailsReasons;

final class TreasuryFinancialAccountsResourceClosedStatusDetails extends DTO
{
    #[Required]
    public TreasuryFinancialAccountsResourceClosedStatusDetailsReasons $reasons;
}
