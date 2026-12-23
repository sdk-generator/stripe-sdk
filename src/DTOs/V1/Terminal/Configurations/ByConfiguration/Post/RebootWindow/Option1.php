<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\RebootWindow;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required]
    public int $end_hour;

    #[Required]
    public int $start_hour;
}
