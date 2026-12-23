<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryFinancialAccountsFinancialAccountBodyFeatures extends DTO
{
    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesCardIssuing $card_issuing;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesDepositInsurance $deposit_insurance;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesFinancialAddresses $financial_addresses;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesInboundTransfers $inbound_transfers;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesIntraStripeFlows $intra_stripe_flows;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesOutboundPayments $outbound_payments;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeaturesOutboundTransfers $outbound_transfers;
}
