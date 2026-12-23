<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Treasury\FinancialAccounts\Post\{
    PlatformRestrictionsInboundFlows, PlatformRestrictionsOutboundFlows
};

final class PlatformRestrictions extends DTO
{
    public PlatformRestrictionsInboundFlows $inbound_flows;

    public PlatformRestrictionsOutboundFlows $outbound_flows;
}
