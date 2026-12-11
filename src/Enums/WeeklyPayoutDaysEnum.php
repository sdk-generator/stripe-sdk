<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - balance_settings_resource_payout_schedule.Weekly_payout_daysItem
 * - transfer_schedule.Weekly_payout_daysItem
 * - V1.Accounts.Post.Settings.Payouts.Schedule.Weekly_payout_daysItem
 * - V1.Accounts.ByAccount.Post.Settings.Payouts.Schedule.Weekly_payout_daysItem
 * - V1.BalanceSettings.Post.Payments.Payouts.Schedule.Weekly_payout_daysItem
 */
enum WeeklyPayoutDaysEnum: string
{
    case Friday = 'friday';
    case Monday = 'monday';
    case Thursday = 'thursday';
    case Tuesday = 'tuesday';
    case Wednesday = 'wednesday';
}
