<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsArray;
use \StripeSDK\Enums\TreasuryFinancialAccountsResourceAbaToggleSettingsStatus;

final class TreasuryFinancialAccountsResourceOutboundAchToggleSettings extends DTO
{
    #[Required]
    public bool $requested;

    #[Required]
    public TreasuryFinancialAccountsResourceAbaToggleSettingsStatus $status;

    #[Required]
    public TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsArray $status_details;
}
