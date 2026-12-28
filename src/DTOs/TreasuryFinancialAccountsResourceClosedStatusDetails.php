<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceClosedStatusDetails\Reasons;

final class TreasuryFinancialAccountsResourceClosedStatusDetails extends DTO
{
    #[Required]
    public Reasons $reasons;
}
