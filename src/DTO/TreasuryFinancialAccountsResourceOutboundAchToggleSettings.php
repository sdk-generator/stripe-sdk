<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceOutboundAchToggleSettingsStatusDetails;
use \StripeSDK\Enums\Status52;

final class TreasuryFinancialAccountsResourceOutboundAchToggleSettings extends DTO
{
    #[Required]
    public bool $requested;

    #[Required]
    public Status52 $status;

    #[Required]
    public TreasuryFinancialAccountsResourceOutboundAchToggleSettingsStatusDetails $status_details;
}
