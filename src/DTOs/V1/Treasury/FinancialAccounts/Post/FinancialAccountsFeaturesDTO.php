<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post;

/**
 * feature_access
 *
 * Encodes whether a FinancialAccount has access to a particular feature. Stripe or the platform can control features via the requested field.
 */
final class FinancialAccountsFeaturesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\CardIssuingDTO $card_issuing;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\DepositInsuranceDTO $deposit_insurance;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\FinancialAddressesDTO $financial_addresses;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\InboundTransfersDTO $inbound_transfers;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\StripeFlowsDTO $intra_stripe_flows;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\OutboundPaymentsDTO $outbound_payments;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\OutboundTransfersDTO $outbound_transfers;
}
