<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TreasuryFinancialAccountsResourceClosedStatusDetailsReasons: string
{
    case AccountRejected = 'account_rejected';
    case ClosedByPlatform = 'closed_by_platform';
    case Other = 'other';
}
