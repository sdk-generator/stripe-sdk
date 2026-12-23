<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceToggleSettingsStatusDetails;
use \StripeSDK\Enums\TreasuryFinancialAccountsResourceToggleSettingsStatus;

final class TreasuryFinancialAccountsResourceToggleSettings extends DTO
{
    #[Required]
    public bool $requested;

    #[Required]
    public TreasuryFinancialAccountsResourceToggleSettingsStatus $status;

    #[Required]
    public TreasuryFinancialAccountsResourceToggleSettingsStatusDetails $status_details;
}
