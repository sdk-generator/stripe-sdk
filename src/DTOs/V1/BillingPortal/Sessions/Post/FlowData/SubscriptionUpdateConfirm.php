<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionUpdateConfirm\{Discounts, Items};

final class SubscriptionUpdateConfirm extends DTO
{
    public Discounts $discounts;

    #[Required]
    public Items $items;

    #[Required, Length(max: 5000)]
    public string $subscription;
}
