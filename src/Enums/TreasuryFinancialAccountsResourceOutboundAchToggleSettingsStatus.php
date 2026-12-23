<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TreasuryFinancialAccountsResourceOutboundAchToggleSettingsStatus: string
{
    case Active = 'active';
    case Pending = 'pending';
    case Restricted = 'restricted';
}
