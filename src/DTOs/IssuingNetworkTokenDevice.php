<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingNetworkTokenDeviceType;

final class IssuingNetworkTokenDevice extends DTO
{
    #[Length(max: 5000)]
    public string $device_fingerprint;

    #[Length(max: 5000)]
    public string $ip_address;

    #[Length(max: 5000)]
    public string $location;

    #[Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $phone_number;

    public IssuingNetworkTokenDeviceType $type;
}
