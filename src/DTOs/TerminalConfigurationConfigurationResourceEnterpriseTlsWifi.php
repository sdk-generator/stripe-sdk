<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TerminalConfigurationConfigurationResourceEnterpriseTlsWifi extends DTO
{
    #[Length(max: 5000)]
    public string $ca_certificate_file;

    #[Required, Length(max: 5000)]
    public string $client_certificate_file;

    #[Required, Length(max: 5000)]
    public string $private_key_file;

    #[Length(max: 5000)]
    public string $private_key_file_password;

    #[Required, Length(max: 5000)]
    public string $ssid;
}
