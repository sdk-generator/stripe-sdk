<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TerminalConfigurationConfigurationResourceRebootWindow extends DTO
{
    #[Required]
    public int $end_hour;

    #[Required]
    public int $start_hour;
}
