<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Treasury;

enum FinancialAccountRestrictedFeatures: string
{
    case CardIssuing = 'card_issuing';
    case DepositInsurance = 'deposit_insurance';
    case FinancialAddressesAba = 'financial_addresses.aba';
    case FinancialAddressesAbaForwarding = 'financial_addresses.aba.forwarding';
    case InboundTransfersAch = 'inbound_transfers.ach';
    case IntraStripeFlows = 'intra_stripe_flows';
    case OutboundPaymentsAch = 'outbound_payments.ach';
    case OutboundPaymentsUsDomesticWire = 'outbound_payments.us_domestic_wire';
    case OutboundTransfersAch = 'outbound_transfers.ach';
    case OutboundTransfersUsDomesticWire = 'outbound_transfers.us_domestic_wire';
    case RemoteDepositCapture = 'remote_deposit_capture';
}
