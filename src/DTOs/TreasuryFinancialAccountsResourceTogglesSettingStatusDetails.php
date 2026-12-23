<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsCode,
    TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsResolution,
    TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsRestriction
};

final class TreasuryFinancialAccountsResourceTogglesSettingStatusDetails extends DTO
{
    #[Required]
    public TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsCode $code;

    public ?TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsResolution $resolution;

    public TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsRestriction $restriction;
}
