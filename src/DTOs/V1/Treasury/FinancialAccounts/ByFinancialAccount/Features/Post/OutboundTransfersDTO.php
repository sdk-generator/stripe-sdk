<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post;

/**
 * outbound_transfers
 *
 * Contains a Feature and settings related to moving money out of the FinancialAccount into another Account with the same owner.
 */
final class OutboundTransfersDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post\OutboundTransfers\TransfersAchDTO $ach;
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post\OutboundTransfers\DomesticWireDTO $us_domestic_wire;
}
