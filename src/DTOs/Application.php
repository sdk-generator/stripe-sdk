<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Application extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Wire('object')]
    public const string OBJECT = 'application';
}
