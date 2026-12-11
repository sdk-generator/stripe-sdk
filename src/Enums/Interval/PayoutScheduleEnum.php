<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Interval;

/**
 * How frequently funds will be paid out. One of `manual` (payouts only created via API call), `daily`, `weekly`, or `monthly`.
 *
 * Used by:
 * - balance_settings_resource_payout_schedule.Interval
 * - V1.Accounts.Post.Settings.Payouts.Schedule.Interval
 * - V1.Accounts.ByAccount.Post.Settings.Payouts.Schedule.Interval
 * - V1.BalanceSettings.Post.Payments.Payouts.Schedule.Interval
 */
enum PayoutScheduleEnum: string
{
    case Daily = 'daily';
    case Manual = 'manual';
    case Monthly = 'monthly';
    case Weekly = 'weekly';
}
