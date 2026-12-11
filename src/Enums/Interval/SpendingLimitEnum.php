<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Interval;

/**
 * Interval (or event) to which the amount applies.
 *
 * Used by:
 * - issuing_card_spending_limit.Interval
 * - issuing_cardholder_spending_limit.Interval
 * - V1.Issuing.Cardholders.Post.Spending_controls.Spending_limitsItem.Interval
 * - V1.Issuing.Cardholders.ByCardholder.Post.Spending_controls.Spending_limitsItem.Interval
 * - V1.Issuing.Cards.Post.Spending_controls.Spending_limitsItem.Interval
 * - V1.Issuing.Cards.ByCard.Post.Spending_controls.Spending_limitsItem.Interval
 */
enum SpendingLimitEnum: string
{
    case AllTime = 'all_time';
    case Daily = 'daily';
    case Monthly = 'monthly';
    case PerAuthorization = 'per_authorization';
    case Weekly = 'weekly';
    case Yearly = 'yearly';
}
