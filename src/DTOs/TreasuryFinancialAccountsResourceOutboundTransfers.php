<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TreasuryFinancialAccountsResourceOutboundTransfers extends DTO
{
    public TreasuryFinancialAccountsResourceOutboundAchToggleSettings $ach;

    public TreasuryFinancialAccountsResourceToggleSettings $us_domestic_wire;
}
