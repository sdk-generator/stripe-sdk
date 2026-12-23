<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post\{
    CardIssuing, DepositInsurance, FinancialAddresses, InboundTransfers, IntraStripeFlows, OutboundPayments,
    OutboundTransfers
};

final class Post extends DTO
{
    public CardIssuing $card_issuing;

    public DepositInsurance $deposit_insurance;

    public StringMap $expand;

    public FinancialAddresses $financial_addresses;

    public InboundTransfers $inbound_transfers;

    public IntraStripeFlows $intra_stripe_flows;

    public OutboundPayments $outbound_payments;

    public OutboundTransfers $outbound_transfers;
}
