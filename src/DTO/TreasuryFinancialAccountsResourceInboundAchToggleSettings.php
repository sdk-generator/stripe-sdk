<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceInboundAchToggleSettingsStatusDetails;
use \StripeSDK\Enums\Status52;

final class TreasuryFinancialAccountsResourceInboundAchToggleSettings extends DTO
{
    #[Required]
    public bool $requested;

    #[Required]
    public Status52 $status;

    #[Required]
    public TreasuryFinancialAccountsResourceInboundAchToggleSettingsStatusDetails $status_details;
}
