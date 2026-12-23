<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PortalSubscriptionUpdateProductAdjustableQuantity extends DTO
{
    #[Required]
    public bool $enabled;

    public ?int $maximum;

    #[Required]
    public int $minimum;
}
