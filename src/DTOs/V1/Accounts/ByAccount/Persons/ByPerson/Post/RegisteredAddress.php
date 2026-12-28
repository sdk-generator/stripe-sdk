<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class RegisteredAddress extends DTO
{
    #[Length(max: 100)]
    public string $city;

    #[Length(max: 5000)]
    public string $country;

    #[Length(max: 200)]
    public string $line1;

    #[Length(max: 200)]
    public string $line2;

    #[Length(max: 5000)]
    public string $postal_code;

    #[Length(max: 5000)]
    public string $state;
}
