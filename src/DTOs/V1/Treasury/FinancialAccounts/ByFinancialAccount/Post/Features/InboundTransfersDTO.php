<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features;

/**
 * inbound_transfers
 */
final class InboundTransfersDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\InboundTransfers\TransfersAchDTO $ach;
}
