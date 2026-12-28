<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\Shipping\Address;

final class Shipping extends DTO
{
    #[Required]
    public Address $address;

    #[Required, Length(max: 5000)]
    public string $name;

    public string $phone;
}
