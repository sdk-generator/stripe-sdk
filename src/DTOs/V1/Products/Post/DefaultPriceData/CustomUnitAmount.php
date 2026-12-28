<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\Post\DefaultPriceData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomUnitAmount extends DTO
{
    #[Required]
    public bool $enabled;

    public int $maximum;

    public int $minimum;

    public int $preset;
}
