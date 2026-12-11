<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.Accounts.Post.Settings.Payouts.Schedule.Weekly_anchor
 * - V1.Accounts.ByAccount.Post.Settings.Payouts.Schedule.Weekly_anchor
 */
enum WeeklyAnchorEnum: string
{
    case Friday = 'friday';
    case Monday = 'monday';
    case Saturday = 'saturday';
    case Sunday = 'sunday';
    case Thursday = 'thursday';
    case Tuesday = 'tuesday';
    case Wednesday = 'wednesday';
}
