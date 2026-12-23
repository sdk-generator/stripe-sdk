<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Restriction: string
{
    case InboundFlows = 'inbound_flows';
    case OutboundFlows = 'outbound_flows';
}
