<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmItemsItem extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000)]
    public string $price;

    public int $quantity;
}
