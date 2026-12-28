<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Fee extends DTO
{
    #[Required]
    public int $amount;

    #[Length(max: 5000), NullableField]
    public ?string $application;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required, Length(max: 5000)]
    public string $type;
}
