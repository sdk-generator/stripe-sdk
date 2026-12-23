<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceInboundAchToggleSettingsStatusDetails;
use \StripeSDK\Enums\Status54;

final class TreasuryFinancialAccountsResourceInboundAchToggleSettings extends DTO
{
    #[Required]
    public bool $requested;

    #[Required]
    public Status54 $status;

    #[Required]
    public TreasuryFinancialAccountsResourceInboundAchToggleSettingsStatusDetails $status_details;
}
