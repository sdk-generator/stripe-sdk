<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Feedback;

/**
 * The customer submitted reason for why they canceled, if the subscription was canceled explicitly by the user.
 *
 * Used by:
 * - cancellation_details.Feedback
 * - portal_subscription_cancellation_reason.OptionsItem
 * - V1.BillingPortal.Configurations.Post.Features.Subscription_cancel.Cancellation_reason.OptionsItem
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Subscription_cancel.Cancellation_reason.OptionsItem
 */
enum CancellationDetailsEnum: string
{
    case CustomerService = 'customer_service';
    case LowQuality = 'low_quality';
    case MissingFeatures = 'missing_features';
    case Other = 'other';
    case SwitchedService = 'switched_service';
    case TooComplex = 'too_complex';
    case TooExpensive = 'too_expensive';
    case Unused = 'unused';
}
