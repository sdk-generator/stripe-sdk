<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Whether to pause payouts on the account as part of the rejection. Defaults to `pause`. Use `none` to leave payouts enabled.
 *
 * Used by:
 * - V1.Accounts.ByAccount.Reject.Post.Payouts_action
 */
enum PayoutsActionEnum: string
{
    case None = 'none';
    case Pause = 'pause';
}
