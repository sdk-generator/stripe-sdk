<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TreasuryFinancialAccountsResourceInboundTransfers extends DTO
{
    public TreasuryFinancialAccountsResourceInboundAchToggleSettings $ach;
}
