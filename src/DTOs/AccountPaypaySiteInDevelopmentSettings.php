<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class AccountPaypaySiteInDevelopmentSettings extends DTO
{
    public bool $password_provided;

    #[Length(max: 5000), NullableField]
    public ?string $username;
}
