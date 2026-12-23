<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\Products\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AdjustableQuantity extends DTO
{
    #[Required]
    public bool $enabled;

    public int $maximum;

    public int $minimum;
}
