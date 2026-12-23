<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmDiscounts,
    PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmItems
};

final class SubscriptionUpdateConfirm extends DTO
{
    public PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmDiscounts $discounts;

    #[Required]
    public PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmItems $items;

    #[Required, Length(max: 5000)]
    public string $subscription;
}
