<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostTerminalConfigurationsConfigurationBodyWifiOption1PersonalPsk extends DTO
{
    #[Required, Length(max: 63)]
    public string $password;

    #[Required, Length(max: 5000)]
    public string $ssid;
}
