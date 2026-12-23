<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SetupAttemptFlowDirectionsItem: string
{
    case Inbound = 'inbound';
    case Outbound = 'outbound';
}
