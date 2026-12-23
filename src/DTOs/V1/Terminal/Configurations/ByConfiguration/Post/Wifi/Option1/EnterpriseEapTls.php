<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Wifi\Option1;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class EnterpriseEapTls extends DTO
{
    public string $ca_certificate_file;

    #[Required]
    public string $client_certificate_file;

    #[Required]
    public string $private_key_file;

    #[Length(max: 5000)]
    public string $private_key_file_password;

    #[Required, Length(max: 5000)]
    public string $ssid;
}
