<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The reason that the subscription was paused.
 *
 * Used by:
 * - subscriptions_resource_paused_status_details_subscription.Type
 */
enum DetailsSubscriptionEnum: string
{
    case FinalPaymentFailure = 'final_payment_failure';
    case FirstPaymentFailure = 'first_payment_failure';
    case PauseRequested = 'pause_requested';
    case System = 'system';
    case TrialEndWithoutPaymentMethod = 'trial_end_without_payment_method';
}
