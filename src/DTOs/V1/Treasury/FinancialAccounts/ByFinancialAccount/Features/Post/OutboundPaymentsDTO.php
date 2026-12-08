<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post;

/**
 * outbound_payments
 *
 * Includes Features related to initiating money movement out of the FinancialAccount to someone else's bucket of money.
 */
final class OutboundPaymentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post\OutboundPayments\PaymentsAchDTO $ach;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post\OutboundPayments\DomesticWireDTO $us_domestic_wire;
}
