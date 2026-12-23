<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{
    TreasuryFinancialAccountsResourceFinancialAddressesFeatures, TreasuryFinancialAccountsResourceInboundTransfers,
    TreasuryFinancialAccountsResourceOutboundPayments, TreasuryFinancialAccountsResourceOutboundTransfers,
    TreasuryFinancialAccountsResourceToggleSettings
};

final class FinancialAccountFeatures extends DTO
{
    public TreasuryFinancialAccountsResourceToggleSettings $card_issuing;

    public TreasuryFinancialAccountsResourceToggleSettings $deposit_insurance;

    public TreasuryFinancialAccountsResourceFinancialAddressesFeatures $financial_addresses;

    public TreasuryFinancialAccountsResourceInboundTransfers $inbound_transfers;

    public TreasuryFinancialAccountsResourceToggleSettings $intra_stripe_flows;

    #[Wire('object')]
    public const string OBJECT = 'treasury.financial_account_features';

    public TreasuryFinancialAccountsResourceOutboundPayments $outbound_payments;

    public TreasuryFinancialAccountsResourceOutboundTransfers $outbound_transfers;
}
