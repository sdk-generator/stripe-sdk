<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TreasuryFinancialAccountsResourceFinancialAddressSupportedNetworks;

final class TreasuryFinancialAccountsResourceFinancialAddress extends DTO
{
    public TreasuryFinancialAccountsResourceAbaRecord $aba;

    public TreasuryFinancialAccountsResourceFinancialAddressSupportedNetworks $supported_networks;

    #[Wire('type')]
    public const string TYPE = 'aba';
}
