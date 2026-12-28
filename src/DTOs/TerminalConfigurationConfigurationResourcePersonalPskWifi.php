<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TerminalConfigurationConfigurationResourcePersonalPskWifi extends DTO
{
    #[Required, Length(max: 5000)]
    public string $password;

    #[Required, Length(max: 5000)]
    public string $ssid;
}
