<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PortalFlowsFlowSubscriptionUpdateConfirmDiscounts, PortalFlowsFlowSubscriptionUpdateConfirmItems
};

final class PortalFlowsFlowSubscriptionUpdateConfirm extends DTO
{
    public ?PortalFlowsFlowSubscriptionUpdateConfirmDiscounts $discounts;

    #[Required]
    public PortalFlowsFlowSubscriptionUpdateConfirmItems $items;

    #[Required, Length(max: 5000)]
    public string $subscription;
}
