<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TreasuryFinancialAccountsResourceAbaToggleSettingsStatus: string
{
    case Active = 'active';
    case Pending = 'pending';
    case Restricted = 'restricted';
}
