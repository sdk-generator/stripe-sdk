<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post;

/**
 * inbound_transfers
 *
 * Contains settings related to adding funds to a FinancialAccount from another Account with the same owner.
 */
final class InboundTransfersDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post\InboundTransfers\TransfersAchDTO $ach;
}
