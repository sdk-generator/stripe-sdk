<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceOutboundAchToggleSettingsStatusDetails;
use \StripeSDK\Enums\TreasuryFinancialAccountsResourceOutboundAchToggleSettingsStatus;

final class TreasuryFinancialAccountsResourceOutboundAchToggleSettings extends DTO
{
    #[Required]
    public bool $requested;

    #[Required]
    public TreasuryFinancialAccountsResourceOutboundAchToggleSettingsStatus $status;

    #[Required]
    public TreasuryFinancialAccountsResourceOutboundAchToggleSettingsStatusDetails $status_details;
}
