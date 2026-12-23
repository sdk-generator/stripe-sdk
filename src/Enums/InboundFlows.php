<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InboundFlows: string
{
    case Restricted = 'restricted';
    case Unrestricted = 'unrestricted';
}
