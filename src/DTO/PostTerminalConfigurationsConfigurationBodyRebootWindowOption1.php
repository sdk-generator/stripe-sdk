<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostTerminalConfigurationsConfigurationBodyRebootWindowOption1 extends DTO
{
    #[Required]
    public int $end_hour;

    #[Required]
    public int $start_hour;
}
