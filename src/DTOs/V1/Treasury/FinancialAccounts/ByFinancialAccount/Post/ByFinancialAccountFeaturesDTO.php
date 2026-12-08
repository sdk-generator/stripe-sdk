<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post;

/**
 * feature_access
 *
 * Encodes whether a FinancialAccount has access to a particular feature, with a status enum and associated `status_details`. Stripe or the platform may control features via the requested field.
 */
final class ByFinancialAccountFeaturesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\CardIssuingDTO $card_issuing;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\DepositInsuranceDTO $deposit_insurance;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\FinancialAddressesDTO $financial_addresses;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\InboundTransfersDTO $inbound_transfers;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\StripeFlowsDTO $intra_stripe_flows;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\OutboundPaymentsDTO $outbound_payments;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\OutboundTransfersDTO $outbound_transfers;
}
