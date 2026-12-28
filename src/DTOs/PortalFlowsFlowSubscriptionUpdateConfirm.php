<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PortalFlowsSubscriptionUpdateConfirmDiscountArray, PortalFlowsSubscriptionUpdateConfirmItemArray
};

final class PortalFlowsFlowSubscriptionUpdateConfirm extends DTO
{
    public ?PortalFlowsSubscriptionUpdateConfirmDiscountArray $discounts;

    #[Required]
    public PortalFlowsSubscriptionUpdateConfirmItemArray $items;

    #[Required, Length(max: 5000)]
    public string $subscription;
}
