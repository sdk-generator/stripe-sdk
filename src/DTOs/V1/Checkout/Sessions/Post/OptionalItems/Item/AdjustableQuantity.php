<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\OptionalItems\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AdjustableQuantity extends DTO
{
    #[Required]
    public bool $enabled;

    public int $maximum;

    public int $minimum;
}
