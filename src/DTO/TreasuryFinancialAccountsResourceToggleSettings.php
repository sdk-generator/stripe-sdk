<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceToggleSettingsStatusDetails;
use \StripeSDK\Enums\Status52;

final class TreasuryFinancialAccountsResourceToggleSettings extends DTO
{
    #[Required]
    public bool $requested;

    #[Required]
    public Status52 $status;

    #[Required]
    public TreasuryFinancialAccountsResourceToggleSettingsStatusDetails $status_details;
}
