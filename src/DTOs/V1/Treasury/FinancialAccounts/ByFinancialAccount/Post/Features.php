<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\{
    CardIssuing, DepositInsurance, FinancialAddresses, InboundTransfers, IntraStripeFlows, OutboundPayments,
    OutboundTransfers
};

final class Features extends DTO
{
    public CardIssuing $card_issuing;

    public DepositInsurance $deposit_insurance;

    public FinancialAddresses $financial_addresses;

    public InboundTransfers $inbound_transfers;

    public IntraStripeFlows $intra_stripe_flows;

    public OutboundPayments $outbound_payments;

    public OutboundTransfers $outbound_transfers;
}
