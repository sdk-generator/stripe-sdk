<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TreasuryFinancialAccountsResourcePlatformRestrictionsOutboundFlows: string
{
    case Restricted = 'restricted';
    case Unrestricted = 'unrestricted';
}
