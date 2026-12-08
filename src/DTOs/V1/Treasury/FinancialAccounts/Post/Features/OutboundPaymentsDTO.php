<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features;

/**
 * outbound_payments
 */
final class OutboundPaymentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\OutboundPayments\PaymentsAchDTO $ach;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\OutboundPayments\DomesticWireDTO $us_domestic_wire;
}
