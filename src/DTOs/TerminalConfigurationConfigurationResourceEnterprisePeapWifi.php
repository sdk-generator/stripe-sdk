<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TerminalConfigurationConfigurationResourceEnterprisePeapWifi extends DTO
{
    #[Length(max: 5000)]
    public string $ca_certificate_file;

    #[Required, Length(max: 5000)]
    public string $password;

    #[Required, Length(max: 5000)]
    public string $ssid;

    #[Required, Length(max: 5000)]
    public string $username;
}
