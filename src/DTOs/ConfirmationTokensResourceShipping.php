<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ConfirmationTokensResourceShipping extends DTO
{
    #[Required]
    public Address $address;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 5000), NullableField]
    public ?string $phone;
}
