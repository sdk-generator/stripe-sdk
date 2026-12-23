<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Cellular;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required]
    public bool $enabled;
}
