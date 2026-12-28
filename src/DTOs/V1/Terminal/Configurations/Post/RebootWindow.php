<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RebootWindow extends DTO
{
    #[Required]
    public int $end_hour;

    #[Required]
    public int $start_hour;
}
