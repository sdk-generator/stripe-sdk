<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features;

/**
 * outbound_transfers
 */
final class OutboundTransfersDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\OutboundTransfers\TransfersAchDTO $ach;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\OutboundTransfers\DomesticWireDTO $us_domestic_wire;
}
