<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Locations;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Tax\Locations\Post\Address;

final class Post extends DTO
{
    #[Required]
    public Address $address;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    #[Wire('type')]
    public const string TYPE = 'performance';
}
