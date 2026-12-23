<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class TreasuryFinancialAccountFeatures extends DTO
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
