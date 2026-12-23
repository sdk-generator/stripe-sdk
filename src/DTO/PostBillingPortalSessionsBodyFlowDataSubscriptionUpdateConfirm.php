<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmDiscounts,
    PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmItems
};

final class PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirm extends DTO
{
    public PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmDiscounts $discounts;

    #[Required]
    public PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmItems $items;

    #[Required, Length(max: 5000)]
    public string $subscription;
}
