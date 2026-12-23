<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post;

enum PlatformRestrictionsInboundFlows: string
{
    case Restricted = 'restricted';
    case Unrestricted = 'unrestricted';
}
