<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ById\Post\PackageDimensions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required]
    public float $height;

    #[Required]
    public float $length;

    #[Required]
    public float $weight;

    #[Required]
    public float $width;
}
