<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The feedback option's status.
 *
 * Used by:
 * - billing.feedback_option.Status
 * - billing.meter.Status
 * - payment_method_domain_resource_payment_method_status.Status
 * - V1.Billing.FeedbackOptions.Get.Query.Status
 * - V1.Billing.Meters.Get.Query.Status
 * - V1.Issuing.Cardholders.Post.Status
 * - V1.Issuing.Cardholders.ByCardholder.Post.Status
 * - V1.Issuing.Cards.Post.Status
 */
enum FeedbackOptionEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
