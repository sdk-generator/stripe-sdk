<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{InboundFlows, OutboundFlows};

final class PlatformRestrictions extends DTO
{
    public InboundFlows $inbound_flows;

    public OutboundFlows $outbound_flows;
}
