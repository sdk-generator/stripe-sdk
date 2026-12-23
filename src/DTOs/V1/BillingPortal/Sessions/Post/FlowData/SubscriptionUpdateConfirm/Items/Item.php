<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionUpdateConfirm\Items;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000)]
    public string $price;

    public int $quantity;
}
