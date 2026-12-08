<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features;

/**
 * inbound_transfers
 */
final class InboundTransfersDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\Features\InboundTransfers\TransfersAchDTO $ach;
}
