<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTreasuryFinancialAccountsFinancialAccountFeaturesBody extends DTO
{
    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyCardIssuing $card_issuing;

    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyDepositInsurance $deposit_insurance;

    public StringMap $expand;

    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyFinancialAddresses $financial_addresses;

    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyInboundTransfers $inbound_transfers;

    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyIntraStripeFlows $intra_stripe_flows;

    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyOutboundPayments $outbound_payments;

    public PostTreasuryFinancialAccountsFinancialAccountFeaturesBodyOutboundTransfers $outbound_transfers;
}
