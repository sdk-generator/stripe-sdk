<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceAbaToggleSettingsStatusDetails;
use \StripeSDK\Enums\Status54;

final class TreasuryFinancialAccountsResourceAbaToggleSettings extends DTO
{
    #[Required]
    public bool $requested;

    #[Required]
    public Status54 $status;

    #[Required]
    public TreasuryFinancialAccountsResourceAbaToggleSettingsStatusDetails $status_details;
}
