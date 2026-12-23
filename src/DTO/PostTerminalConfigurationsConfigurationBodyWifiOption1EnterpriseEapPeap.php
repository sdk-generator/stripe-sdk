<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostTerminalConfigurationsConfigurationBodyWifiOption1EnterpriseEapPeap extends DTO
{
    public string $ca_certificate_file;

    #[Required, Length(max: 5000)]
    public string $password;

    #[Required, Length(max: 5000)]
    public string $ssid;

    #[Required, Length(max: 5000)]
    public string $username;
}
