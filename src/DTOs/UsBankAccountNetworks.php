<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\UsBankAccountNetworksSupported;

final class UsBankAccountNetworks extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $preferred;

    #[Required]
    public UsBankAccountNetworksSupported $supported;
}
