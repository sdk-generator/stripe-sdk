<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    TreasuryFinancialAccountsResourcePlatformRestrictionsInboundFlows,
    TreasuryFinancialAccountsResourcePlatformRestrictionsOutboundFlows
};

final class TreasuryFinancialAccountsResourcePlatformRestrictions extends DTO
{
    public ?TreasuryFinancialAccountsResourcePlatformRestrictionsInboundFlows $inbound_flows;

    public ?TreasuryFinancialAccountsResourcePlatformRestrictionsOutboundFlows $outbound_flows;
}
