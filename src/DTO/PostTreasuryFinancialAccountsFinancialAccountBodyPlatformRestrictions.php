<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{InboundFlows, OutboundFlows};

final class PostTreasuryFinancialAccountsFinancialAccountBodyPlatformRestrictions extends DTO
{
    public InboundFlows $inbound_flows;

    public OutboundFlows $outbound_flows;
}
