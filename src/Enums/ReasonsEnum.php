<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - treasury_financial_accounts_resource_closed_status_details.ReasonsItem
 */
enum ReasonsEnum: string
{
    case AccountRejected = 'account_rejected';
    case ClosedByPlatform = 'closed_by_platform';
    case Other = 'other';
}
