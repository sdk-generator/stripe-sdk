<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent;

enum PostFlowDirections: string
{
    case Inbound = 'inbound';
    case Outbound = 'outbound';
}
