<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum OutboundFlows: string
{
    case Restricted = 'restricted';
    case Unrestricted = 'unrestricted';
}
