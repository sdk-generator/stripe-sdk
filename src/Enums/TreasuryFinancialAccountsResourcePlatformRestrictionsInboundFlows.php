<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TreasuryFinancialAccountsResourcePlatformRestrictionsInboundFlows: string
{
    case Restricted = 'restricted';
    case Unrestricted = 'unrestricted';
}
