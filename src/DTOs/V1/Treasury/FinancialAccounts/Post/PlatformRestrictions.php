<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    TreasuryFinancialAccountsResourcePlatformRestrictionsInboundFlows,
    TreasuryFinancialAccountsResourcePlatformRestrictionsOutboundFlows
};

final class PlatformRestrictions extends DTO
{
    public TreasuryFinancialAccountsResourcePlatformRestrictionsInboundFlows $inbound_flows;

    public TreasuryFinancialAccountsResourcePlatformRestrictionsOutboundFlows $outbound_flows;
}
