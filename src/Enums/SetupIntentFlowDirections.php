<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SetupIntentFlowDirections: string
{
    case Inbound = 'inbound';
    case Outbound = 'outbound';
}
