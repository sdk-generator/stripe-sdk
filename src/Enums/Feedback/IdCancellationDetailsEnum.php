<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Feedback;

/**
 * Used by:
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Cancellation_details.Feedback
 * - V1.Subscriptions.BySubscriptionExposedId.Delete.Cancellation_details.Feedback
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Cancellation_details.Feedback
 */
enum IdCancellationDetailsEnum: string
{
    case Empty_ = '';
    case CustomerService = 'customer_service';
    case LowQuality = 'low_quality';
    case MissingFeatures = 'missing_features';
    case Other = 'other';
    case SwitchedService = 'switched_service';
    case TooComplex = 'too_complex';
    case TooExpensive = 'too_expensive';
    case Unused = 'unused';
}
