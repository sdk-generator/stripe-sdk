<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTreasuryFinancialAccountsBodyFeatures extends DTO
{
    public PostTreasuryFinancialAccountsBodyFeaturesCardIssuing $card_issuing;

    public PostTreasuryFinancialAccountsBodyFeaturesDepositInsurance $deposit_insurance;

    public PostTreasuryFinancialAccountsBodyFeaturesFinancialAddresses $financial_addresses;

    public PostTreasuryFinancialAccountsBodyFeaturesInboundTransfers $inbound_transfers;

    public PostTreasuryFinancialAccountsBodyFeaturesIntraStripeFlows $intra_stripe_flows;

    public PostTreasuryFinancialAccountsBodyFeaturesOutboundPayments $outbound_payments;

    public PostTreasuryFinancialAccountsBodyFeaturesOutboundTransfers $outbound_transfers;
}
